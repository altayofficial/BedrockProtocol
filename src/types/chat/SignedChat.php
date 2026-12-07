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

namespace pocketmine\network\mcpe\protocol\types\chat;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\utils\Limits;

/**
 * @see ChatPacket
 */
final class SignedChat{

	public function __construct(
		private string $keyId,
		private string $senderId,
		private string $messageId,
		private string $scanText,
		private string $redactedText,
		private string $authorName,
		private string $signature,
	){}

	public function getKeyId() : string{ return $this->keyId; }

	public function getSenderId() : string{ return $this->senderId; }

	public function getMessageId() : string{ return $this->messageId; }

	public function getScanText() : string{ return $this->scanText; }

	public function getRedactedText() : string{ return $this->redactedText; }

	public function getAuthorName() : string{ return $this->authorName; }

	public function getSignature() : string{ return $this->signature; }

	public static function read(ByteBufferReader $in) : self{
		$keyId = CommonTypes::getString($in, Limits::INT16_MAX);
		$senderId = CommonTypes::getString($in, Limits::INT16_MAX);
		$messageId = CommonTypes::getString($in, Limits::INT16_MAX);
		$scanText = CommonTypes::getString($in, Limits::INT16_MAX);
		$redactedText = CommonTypes::getString($in, Limits::INT16_MAX);
		$authorName = CommonTypes::getString($in, Limits::INT16_MAX);
		$signature = CommonTypes::getString($in, Limits::INT16_MAX);

		return new self(
			$keyId,
			$senderId,
			$messageId,
			$scanText,
			$redactedText,
			$authorName,
			$signature,
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->keyId);
		CommonTypes::putString($out, $this->senderId);
		CommonTypes::putString($out, $this->messageId);
		CommonTypes::putString($out, $this->scanText);
		CommonTypes::putString($out, $this->redactedText);
		CommonTypes::putString($out, $this->authorName);
		CommonTypes::putString($out, $this->signature);
	}
}
