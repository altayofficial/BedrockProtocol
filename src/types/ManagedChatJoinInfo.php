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

namespace pocketmine\network\mcpe\protocol\types;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * @see ServerJoinInformation
 */
final class ManagedChatJoinInfo{
	public function __construct(
		private ?bool $enabled,
		private ?bool $globalChatEnabled = null
	){}

	public function isEnabled() : ?bool{ return $this->enabled; }

	public function isGlobalChatEnabled() : ?bool{ return $this->globalChatEnabled; }

	public static function read(ByteBufferReader $in) : self{
		$enabled = CommonTypes::readOptional($in, CommonTypes::getBool(...));
		$globalChatEnabled = CommonTypes::readOptional($in, CommonTypes::getBool(...));

		return new self($enabled, $globalChatEnabled);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->enabled, CommonTypes::putBool(...));
		CommonTypes::writeOptional($out, $this->globalChatEnabled, CommonTypes::putBool(...));
	}
}
