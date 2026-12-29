<?php
/**
 * @author Piotr Mrowczynski <piotr@owncloud.com>
 *
 * @copyright Copyright (c) 2023, ownCloud GmbH
 * Modified by BW-Tech GmbH on 2026-12-29: incomplete transfers, little free space.
 * @license AGPL-3.0
 *
 * This code is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License, version 3,
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License, version 3,
 * along with this program.  If not, see <http://www.gnu.org/licenses/>
 *
 */
namespace OCA\Richdocuments\Tests\Controller;

use OCA\Richdocuments\Controller\WopiController;
use OCA\Richdocuments\AppConfig;
use OCA\Richdocuments\Db\Wopi;
use OCA\Richdocuments\FileService;

use OCP\IRequest;
use OCP\IConfig;
use OCP\IL10N;
use OCP\ILogger;
use OCP\IUserManager;
use OCP\IURLGenerator;
use OCP\AppFramework\Http;
use OCP\Files\File;
use OCP\Files\IRootFolder;
use OCP\Files\Storage\IStorage;
use OCP\Security\ISecureRandom;

/**
 * php://input ist auf der Kommandozeile immer leer, hier liefert es $content.
 */
class PhpInput {
	/** @var resource|null */
	public $context;
	public static string $content = '';
	private int $position = 0;

	public function stream_open(string $path): bool {
		return $path === 'php://input';
	}

	public function stream_read(int $count): string {
		$part = \substr(self::$content, $this->position, $count);
		$this->position += \strlen($part);
		return $part;
	}

	public function stream_eof(): bool {
		return $this->position >= \strlen(self::$content);
	}

	public function stream_stat(): array {
		return [];
	}
}

/**
 * Class WopiControllerTest
 *
 * @group DB
 *
 * @package OCA\Richdocuments\Tests\Controller
 */
class WopiControllerTest extends \Test\TestCase {
	/**
	 * @var IRequest
	 */
	private $request;

	/**
	 * @var IConfig
	 */
	private $settings;

	/**
	 * @var AppConfig
	 */
	private $appConfig;

	/**
	 * @var IL10N
	 */
	private $l10n;

	/**
	 * @var ILogger
	 */
	private $logger;
	
	/**
	 * @var FileService
	 */
	private $fileService;

	/**
	 * @var IRootFolder
	 */
	private $rootFolder;

	/**
	 * @var IURLGenerator
	 */
	private $urlGenerator;

	/**
	 * @var IUserManager
	 */
	private $userManager;

	/**
	 * @var ISecureRandom
	 */
	private $secureRandom;

	/**
	 * @var WopiController
	 */
	private $wopiController;

	public function setUp(): void {
		parent::setUp();
		$this->request = $this->createMock(IRequest::class);
		$this->settings = $this->createMock(IConfig::class);
		$this->appConfig = $this->createMock(AppConfig::class);
		$this->l10n = $this->createMock(IL10N::class);
		$this->logger = $this->createMock(ILogger::class);
		$this->fileService = $this->createMock(FileService::class);
		$this->rootFolder = $this->createMock(IRootFolder::class);
		$this->urlGenerator = $this->createMock(IURLGenerator::class);
		$this->userManager = $this->createMock(IUserManager::class);
		$this->secureRandom = $this->createMock(ISecureRandom::class);

		$this->wopiController = new WopiController(
			'richdocuments',
			$this->request,
			$this->settings,
			$this->appConfig,
			$this->l10n,
			$this->logger,
			$this->fileService,
			$this->urlGenerator,
			$this->userManager,
			$this->secureRandom,
			\OC::$server->getTempManager()
		);
	}

	public function testConstructor() {
		// NOTE: Wopi controller implements the WOPI protocol like other WOPI hosts
		//  and code heavily overlaps, it is ok to test only constructor for the moment
		$this->assertInstanceOf(WopiController::class, $this->wopiController);
	}

	public static function transfers(): array {
		// Es kommen stets 10 Bytes an
		return [
			'complete' => ['10', true],
			'length unknown' => [null, true],
			'length empty' => ['', true],
			'connection lost' => ['15', false],
		];
	}

	/**
	 * @dataProvider transfers
	 */
	public function testPutFileOnlyStoresCompleteDocuments(?string $length, bool $stored): void {
		$this->useTokenFor('42', $length);
		$file = $this->useDocument(4, -2);
		$written = null;
		$file->expects($stored ? $this->once() : $this->never())->method('putContent')->willReturnCallback(function ($content) use (&$written) {
			$written = \stream_get_contents($content);
		});

		$response = $this->receive('0123456789', fn () => $this->wopiController->wopiPutFile('42'));

		$this->assertSame($stored ? Http::STATUS_OK : Http::STATUS_BAD_REQUEST, $response->getStatus());
		$this->assertSame($stored ? '0123456789' : null, $written);
	}

	public static function littleSpace(): array {
		// Das neue Dokument hat 10 Bytes, das bisherige 4
		return [
			'fits next to the old document' => ['11.1.4.0', 10, true],
			'would be cut off by older versions' => ['11.1.4.0', 9, false],
			'fits instead of the old document' => ['11.1.5.0', 6, true],
			'does not fit' => ['11.1.5.0', 5, false],
			'nothing free' => ['11.1.5.0', 0, false],
			'free space not known' => ['11.1.5.0', -2, true],
			'storage without an answer' => ['11.1.5.0', false, true],
		];
	}

	/**
	 * @dataProvider littleSpace
	 */
	public function testPutFileKeepsTheDocumentIfTheNewOneDoesNotFit(string $version, $free, bool $stored): void {
		$this->settings->method('getSystemValue')->with('version')->willReturn($version);
		$this->useTokenFor('42', '10');
		$file = $this->useDocument(4, $free);
		$file->expects($stored ? $this->once() : $this->never())->method('putContent');

		$response = $this->receive('0123456789', fn () => $this->wopiController->wopiPutFile('42'));

		$this->assertSame($stored ? Http::STATUS_OK : Http::STATUS_REQUEST_ENTITY_TOO_LARGE, $response->getStatus());
	}

	/**
	 * @dataProvider transfers
	 */
	public function testPutFileRelativeOnlyCreatesCompleteDocuments(?string $length, bool $stored): void {
		$this->useTokenFor('42', $length);
		$file = $this->createMock(File::class);
		$file->method('getPath')->willReturn('/owner/files/document.odt');
		$this->fileService->method('getFileHandle')->willReturn($file);
		$newFile = $this->createMock(File::class);
		$newFile->method('getId')->willReturn(43);
		$newFile->expects($stored ? $this->once() : $this->never())->method('putContent');
		$this->fileService->expects($stored ? $this->once() : $this->never())->method('newFile')->willReturn($newFile);

		$response = $this->receive('0123456789', fn () => $this->wopiController->wopiPutFileRelative('42'));

		$this->assertSame($stored ? Http::STATUS_OK : Http::STATUS_BAD_REQUEST, $response->getStatus());
	}

	private function useDocument(int $size, $free) {
		$storage = $this->createMock(IStorage::class);
		$storage->method('free_space')->with('files/document.odt')->willReturn($free);
		$file = $this->createMock(File::class);
		$file->method('getStorage')->willReturn($storage);
		$file->method('getInternalPath')->willReturn('files/document.odt');
		$file->method('getSize')->willReturn($size);
		$this->fileService->method('getFileHandle')->willReturn($file);
		return $file;
	}

	private function receive(string $content, callable $call) {
		PhpInput::$content = $content;
		\stream_wrapper_unregister('php');
		\stream_wrapper_register('php', PhpInput::class);
		try {
			return $call();
		} finally {
			\stream_wrapper_restore('php');
		}
	}

	private function useTokenFor(string $fileId, ?string $length): void {
		$token = (new Wopi())->generateToken($fileId, 0, Wopi::ATTR_CAN_VIEW | Wopi::ATTR_CAN_UPDATE, 'http://localhost', 'owner', 'editor');
		$this->request->method('getParam')->willReturn($token['access_token']);
		$this->request->method('getHeader')->willReturnMap([
			['Content-Length', $length],
			['X-WOPI-SuggestedTarget', 'copy.odt'],
			['X-LOOL-WOPI-Timestamp', null],
		]);
	}
}
