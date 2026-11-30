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
use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\types\inventory\InventoryTransactionChangedSlotsHack;
use function str_repeat;

class InventoryTransactionChangedSlotsHackTest extends TestCase{

	private static function entry(int $slots) : string{
		$out = new ByteBufferWriter();
		Byte::writeUnsigned($out, 28);
		VarInt::writeUnsignedInt($out, $slots);
		$out->writeByteArray(str_repeat("\x00", $slots));
		return $out->getData();
	}

	private static function entries(int $count) : string{
		$out = new ByteBufferWriter();
		VarInt::writeUnsignedInt($out, $count);
		$out->writeByteArray(str_repeat(self::entry(0), $count));
		return $out->getData();
	}

	public function testAsManySlotsAsAByteCanNameAreRead() : void{
		$entry = InventoryTransactionChangedSlotsHack::read(new ByteBufferReader(self::entry(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH)));

		self::assertSame(28, $entry->getContainerId());
		self::assertCount(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH, $entry->getChangedSlotIndexes());
	}

	public function testMoreSlotsThanAByteCanNameAreRefused() : void{
		$this->expectException(PacketDecodeException::class);
		InventoryTransactionChangedSlotsHack::read(new ByteBufferReader(self::entry(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH + 1)));
	}

	public function testALengthIsRefusedBeforeWhatItAnnouncesIsRead() : void{
		//only the length, with none of the bytes it announces: looping to find that out is the cost to avoid
		$out = new ByteBufferWriter();
		Byte::writeUnsigned($out, 28);
		VarInt::writeUnsignedInt($out, 4000000000);

		$this->expectException(PacketDecodeException::class);
		InventoryTransactionChangedSlotsHack::read(new ByteBufferReader($out->getData()));
	}

	public function testAsManyEntriesAsThereAreContainerIdsAreRead() : void{
		$entries = InventoryTransactionChangedSlotsHack::readList(new ByteBufferReader(self::entries(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH)));

		self::assertCount(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH, $entries);
	}

	public function testMoreEntriesThanThereAreContainerIdsAreRefused() : void{
		$this->expectException(PacketDecodeException::class);
		InventoryTransactionChangedSlotsHack::readList(new ByteBufferReader(self::entries(InventoryTransactionChangedSlotsHack::MAX_LIST_LENGTH + 1)));
	}
}
