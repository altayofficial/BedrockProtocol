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

namespace pocketmine\network\mcpe\protocol\types\inventory;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\PacketDecodeException;
use function count;

final class InventoryTransactionChangedSlotsHack{
	/**
	 * A slot index is one byte and so is a container ID. A longer list of either can only name the same ones
	 * again, so it is refused before anything is read: the length comes from the client, and it used to be
	 * walked whatever it said.
	 */
	public const MAX_LIST_LENGTH = 256;

	/**
	 * @param int[] $changedSlotIndexes
	 */
	public function __construct(
		private int $containerId,
		private array $changedSlotIndexes
	){}

	public function getContainerId() : int{ return $this->containerId; }

	/** @return int[] */
	public function getChangedSlotIndexes() : array{ return $this->changedSlotIndexes; }

	/**
	 * Reads the list of these a transaction carries.
	 *
	 * @return self[]
	 * @phpstan-return list<self>
	 *
	 * @throws PacketDecodeException
	 */
	public static function readList(ByteBufferReader $in) : array{
		$len = VarInt::readUnsignedInt($in);
		if($len > self::MAX_LIST_LENGTH){
			throw new PacketDecodeException("Too many changed slot entries ($len), at most " . self::MAX_LIST_LENGTH . " can differ");
		}
		$result = [];
		for($i = 0; $i < $len; ++$i){
			$result[] = self::read($in);
		}
		return $result;
	}

	/**
	 * @throws PacketDecodeException
	 */
	public static function read(ByteBufferReader $in) : self{
		$containerId = Byte::readUnsigned($in);
		$len = VarInt::readUnsignedInt($in);
		if($len > self::MAX_LIST_LENGTH){
			throw new PacketDecodeException("Too many changed slots for container $containerId ($len), at most " . self::MAX_LIST_LENGTH . " can differ");
		}
		$changedSlots = [];
		for($i = 0; $i < $len; ++$i){
			$changedSlots[] = Byte::readUnsigned($in);
		}
		return new self($containerId, $changedSlots);
	}

	public function write(ByteBufferWriter $out) : void{
		Byte::writeUnsigned($out, $this->containerId);
		VarInt::writeUnsignedInt($out, count($this->changedSlotIndexes));
		foreach($this->changedSlotIndexes as $index){
			Byte::writeUnsigned($out, $index);
		}
	}
}
