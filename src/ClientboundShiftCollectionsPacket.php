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

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\types\ShiftCollection;
use function count;

class ClientboundShiftCollectionsPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_SHIFT_COLLECTIONS_PACKET;

	/**
	 * @var ShiftCollection[]
	 * @phpstan-var list<ShiftCollection>
	 */
	private array $collections;

	/**
	 * @generate-create-func
	 * @param ShiftCollection[] $collections
	 * @phpstan-param list<ShiftCollection> $collections
	 */
	public static function create(array $collections) : self{
		$result = new self;
		$result->collections = $collections;
		return $result;
	}

	/**
	 * @return ShiftCollection[]
	 * @phpstan-return list<ShiftCollection>
	 */
	public function getCollections() : array{ return $this->collections; }

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->collections = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$this->collections[] = ShiftCollection::read($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		VarInt::writeUnsignedInt($out, count($this->collections));
		foreach($this->collections as $collection){
			$collection->write($out);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundShiftCollections($this);
	}
}
