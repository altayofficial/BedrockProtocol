<?php

/*
 *
 *      _    _ _
 *     / \  | | |_ __ _ _   _
 *    / _ \ | | __/ _` | | | |
 *   / ___ \| | || (_| | |_| |
 *  /_/   \_\_|\__\__,_|\__, |
 *                       |___/
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Original work by the PocketMine Team.
 * https://www.pocketmine.net/
 *
 * @author Altay Team
 * @link https://github.com/altayofficial
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types\resourcepacks;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

final class RemotePackSettingsLocalization{

	/**
	 * @param string[] $localizedValues
	 * @phpstan-param array<string, string> $localizedValues
	 */
	public function __construct(
		private string $locKey,
		private array $localizedValues
	){}

	public function getLocKey() : string{ return $this->locKey; }

	/**
	 * @return string[]
	 * @phpstan-return array<string, string>
	 */
	public function getLocalizedValues() : array{ return $this->localizedValues; }

	public static function read(ByteBufferReader $in) : self{
		$locKey = CommonTypes::getString($in);

		$localizedValues = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$locale = CommonTypes::getString($in);
			$localizedValues[$locale] = CommonTypes::getString($in);
		}

		return new self($locKey, $localizedValues);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->locKey);

		VarInt::writeUnsignedInt($out, count($this->localizedValues));
		foreach($this->localizedValues as $locale => $value){
			CommonTypes::putString($out, (string) $locale);
			CommonTypes::putString($out, $value);
		}
	}
}
