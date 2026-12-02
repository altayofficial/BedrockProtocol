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

namespace pocketmine\network\mcpe\protocol;

use PHPUnit\Framework\TestCase;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use function array_fill;
use function str_repeat;

class BlockActorDataPacketTest extends TestCase{

	private static function roundTrip(CompoundTag $nbt) : BlockActorDataPacket{
		$writer = new ByteBufferWriter();
		BlockActorDataPacket::create(new BlockPosition(1, 2, 3), new CacheableNbt($nbt))->encode($writer);

		$decoded = new BlockActorDataPacket();
		$decoded->decode(new ByteBufferReader($writer->getData()));
		return $decoded;
	}

	public function testLongSignTextIsAccepted() : void{
		$nbt = CompoundTag::create()
			->setString("id", "Sign")
			->setTag("FrontText", CompoundTag::create()->setString("Text", str_repeat("a", 1000)))
			->setTag("BackText", CompoundTag::create()->setString("Text", str_repeat("b", 1000)));

		$decoded = self::roundTrip($nbt);
		self::assertTrue($nbt->equals($decoded->nbt->getRoot()));
	}

	public function testTinyTagFloodIsRefused() : void{
		//one byte on the wire per tag, about a hundred bytes each once decoded
		$nbt = CompoundTag::create()->setTag("flood", new ListTag(array_fill(0, BlockActorDataPacket::MAX_NBT_READS, new ByteTag(0))));

		$this->expectException(PacketDecodeException::class);
		self::roundTrip($nbt);
	}
}
