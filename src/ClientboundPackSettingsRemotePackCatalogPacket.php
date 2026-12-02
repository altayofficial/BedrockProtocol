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
use pocketmine\network\mcpe\protocol\types\resourcepacks\RemotePackSettingsPack;
use function count;

class ClientboundPackSettingsRemotePackCatalogPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_PACK_SETTINGS_REMOTE_PACK_CATALOG_PACKET;

	/**
	 * @var RemotePackSettingsPack[]
	 * @phpstan-var list<RemotePackSettingsPack>
	 */
	private array $packs;

	/**
	 * @generate-create-func
	 * @param RemotePackSettingsPack[] $packs
	 * @phpstan-param list<RemotePackSettingsPack> $packs
	 */
	public static function create(array $packs) : self{
		$result = new self;
		$result->packs = $packs;
		return $result;
	}

	/**
	 * @return RemotePackSettingsPack[]
	 * @phpstan-return list<RemotePackSettingsPack>
	 */
	public function getPacks() : array{ return $this->packs; }

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->packs = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$this->packs[] = RemotePackSettingsPack::read($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out) : void{
		VarInt::writeUnsignedInt($out, count($this->packs));
		foreach($this->packs as $pack){
			$pack->write($out);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundPackSettingsRemotePackCatalog($this);
	}
}
