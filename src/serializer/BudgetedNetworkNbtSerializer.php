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

namespace pocketmine\network\mcpe\protocol\serializer;

use pocketmine\nbt\NbtDataException;

/**
 * Network NBT reader that gives up once the data asks for too many values.
 *
 * Every tag costs at least one read here and around a hundred bytes of memory once decoded, while a tag can be as
 * small as one byte on the wire (think a list of TAG_Byte). So capping reads caps what the decoded tree costs,
 * whatever the size of the buffer, and a big but honest payload like a long string still goes through.
 *
 * The budget covers everything one instance reads, so use a new one for each root.
 */
final class BudgetedNetworkNbtSerializer extends NetworkNbtSerializer{
	private int $reads = 0;

	public function __construct(
		private int $maxReads
	){
		parent::__construct();
	}

	/**
	 * @throws NbtDataException
	 */
	private function spend() : void{
		if(++$this->reads > $this->maxReads){
			throw new NbtDataException("NBT asks for more than $this->maxReads values");
		}
	}

	public function readByte() : int{
		$this->spend();
		return parent::readByte();
	}

	public function readSignedByte() : int{
		$this->spend();
		return parent::readSignedByte();
	}

	public function readShort() : int{
		$this->spend();
		return parent::readShort();
	}

	public function readSignedShort() : int{
		$this->spend();
		return parent::readSignedShort();
	}

	public function readInt() : int{
		$this->spend();
		return parent::readInt();
	}

	public function readLong() : int{
		$this->spend();
		return parent::readLong();
	}

	public function readFloat() : float{
		$this->spend();
		return parent::readFloat();
	}

	public function readDouble() : float{
		$this->spend();
		return parent::readDouble();
	}

	public function readString() : string{
		$this->spend();
		return parent::readString();
	}

	//ok so readByteArray() and readIntArray() get their lengths and elements through readInt(), already paid for
}
