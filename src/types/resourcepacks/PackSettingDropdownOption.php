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

final class PackSettingDropdownOption{

	public function __construct(
		private string $name,
		private string $text
	){}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	public static function read(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);

		return new self($name, $text);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
	}

	/**
	 * @return self[]
	 * @phpstan-return list<self>
	 */
	public static function readList(ByteBufferReader $in) : array{
		$options = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$options[] = self::read($in);
		}
		return $options;
	}

	/**
	 * @param self[] $options
	 * @phpstan-param list<self> $options
	 */
	public static function writeList(ByteBufferWriter $out, array $options) : void{
		VarInt::writeUnsignedInt($out, count($options));
		foreach($options as $option){
			$option->write($out);
		}
	}
}
