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

namespace pocketmine\network\mcpe\protocol\types\attribute;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

/**
 * @see AttributeValueColor
 */
abstract class AttributeValueColorValue{

	abstract public function getTypeId() : int;

	abstract public function write(ByteBufferWriter $out) : void;

	public static function readRgb(ByteBufferReader $in) : self{
		return match(VarInt::readUnsignedInt($in)){
			AttributeValueColorRgbArray::ID => AttributeValueColorRgbArray::read($in),
			AttributeValueColorString::ID => AttributeValueColorString::read($in),
			default => throw new PacketDecodeException("Unknown RGB color type"),
		};
	}

	public static function writeRgb(ByteBufferWriter $out, self $color) : void{
		VarInt::writeUnsignedInt($out, $color->getTypeId());
		$color->write($out);
	}
}
