<?php
/**
 * @author Piotr Mrowczynski <piotr@owncloud.com>
 *
 * @copyright Copyright (c) 2023, ownCloud GmbH
 * Modified by BW-Tech GmbH on 2026-12-27: incomplete transfers.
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
use OCP\Security\ISecureRandom;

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
		// php://input ist hier immer leer, es kommen also stets 0 Bytes an
		return [
			'complete' => ['0', true],
			'length unknown' => [null, true],
			'length empty' => ['', true],
			'connection lost' => ['5', false],
		];
	}

	/**
	 * @dataProvider transfers
	 */
	public function testPutFileOnlyStoresCompleteDocuments(?string $length, bool $stored): void {
		$this->useTokenFor('42', $length);
		$file = $this->createMock(File::class);
		$this->fileService->method('getFileHandle')->willReturn($file);
		$file->expects($stored ? $this->once() : $this->never())->method('putContent');

		$response = $this->wopiController->wopiPutFile('42');

		$this->assertSame($stored ? Http::STATUS_OK : Http::STATUS_BAD_REQUEST, $response->getStatus());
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

		$response = $this->wopiController->wopiPutFileRelative('42');

		$this->assertSame($stored ? Http::STATUS_OK : Http::STATUS_BAD_REQUEST, $response->getStatus());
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
