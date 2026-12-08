<?php

namespace Like\Eloquent\IdeHelper\Tests;

use Illuminate\Container\Container;
use Like\Eloquent\IdeHelper\Config;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/laravel-functions.php';

class LaravelFunctionsTest extends TestCase {
	protected function setUp(): void {
		parent::setUp();
		Container::setInstance(new Container());
	}

	protected function tearDown(): void {
		Container::setInstance(null);
		parent::tearDown();
	}

	public function testBasePathReturnsCwdWhenNotBound(): void {
		$this->assertSame(getcwd(), base_path());
	}

	public function testBasePathReturnsBoundValueWhenBound(): void {
		$expected = DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'custom-project';
		Container::getInstance()->instance('base-path', $expected);

		$this->assertSame($expected, base_path());
	}

	public function testBasePathAppendsRelativePathWithoutDuplicateSeparator(): void {
		$base = DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'custom-project' . DIRECTORY_SEPARATOR;
		Container::getInstance()->instance('base-path', $base);

		$expected = DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'custom-project' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Models';

		$this->assertSame($expected, base_path('src' . DIRECTORY_SEPARATOR . 'Models'));
	}

	public function testBasePathReturnsAbsolutePathUnchanged(): void {
		$base = DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'custom-project';
		$absolute = DIRECTORY_SEPARATOR . 'var' . DIRECTORY_SEPARATOR . 'www' . DIRECTORY_SEPARATOR . 'Models';
		Container::getInstance()->instance('base-path', $base);

		$this->assertSame($absolute, base_path($absolute));
	}

	public function testConfigReturnsNullWhenNotBound(): void {
		$this->assertNull(config());
	}

	public function testConfigReturnsBoundInstanceWhenBound(): void {
		$config = new Config(['ide-helper' => ['model_locations' => ['src/Models']]]);
		Container::getInstance()->instance('config', $config);

		$this->assertSame($config, config());
	}
}
