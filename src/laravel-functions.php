<?php

use Illuminate\Container\Container;

function base_path($path = '') {
	$basePath = Container::getInstance()->bound('base-path')
		? Container::getInstance()->make('base-path')
		: getcwd();

	if ($path === '') {
		return $basePath;
	}

	if (strpos($path, DIRECTORY_SEPARATOR) === 0) {
		return $path;
	}

	return rtrim($basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
}

function config() {
	return Container::getInstance()->bound('config')
		? Container::getInstance()->make('config')
		: null;
}
