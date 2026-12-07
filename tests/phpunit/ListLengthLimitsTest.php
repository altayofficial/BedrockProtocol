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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\inventory\NormalTransactionData;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\CraftRecipeAutoStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\DeprecatedCraftingResultsStackRequestAction;
use pocketmine\network\mcpe\protocol\types\inventory\stackrequest\ItemStackRequest;
use pocketmine\network\mcpe\protocol\types\inventory\TransactionData;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\types\skin\PersonaPieceTintColor;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPiece;
use pocketmine\network\mcpe\protocol\types\skin\SkinAnimation;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use pocketmine\network\mcpe\protocol\types\skin\SkinImage;
use Ramsey\Uuid\Uuid;
use function array_fill;
use function intdiv;
use function min;
use function str_repeat;

class ListLengthLimitsTest extends TestCase{

	private static function varint(int $value) : string{
		$out = new ByteBufferWriter();
		VarInt::writeUnsignedInt($out, $value);
		return $out->getData();
	}

	private static function text(int $parameters) : string{
		return "\x00\x02\x02\x00" . self::varint($parameters) . str_repeat("\x00", $parameters) . "\x00\x00\x00\x00";
	}

	private static function authInput(int $flags, int $blockActions) : string{
		return str_repeat("\x00", 32) .
			self::varint($flags) . str_repeat("\x00", $flags) .
			"\x01\x00\x00" . str_repeat("\x00", 8) . "\x00" . str_repeat("\x00", 12) .
			"\x00\x00" .
			"\x01" . self::varint($blockActions) . str_repeat("\x00", $blockActions * 5) .
			"\x00\x00" . str_repeat("\x00", 28);
	}

	private static function stackRequests(int $requests) : string{
		return self::varint($requests) . str_repeat("\x00\x00\x00\x00\x00\x00\x00", $requests);
	}

	private static function stackRequest(string $actions, int $actionCount, int $filterStrings) : string{
		return "\x01\x00" . self::varint($actionCount) . $actions . self::varint($filterStrings) . str_repeat("\x00", $filterStrings) . "\x00\x00\x00\x00";
	}

	private static function stackRequestsWithResults(int $results) : string{
		$perRequest = DeprecatedCraftingResultsStackRequestAction::MAX_RESULTS;
		$requests = intdiv($results + $perRequest - 1, $perRequest);
		$payload = self::varint($requests);
		for($left = $results; $left > 0; $left -= $perRequest){
			$count = min($left, $perRequest);
			$payload .= "\x00" . self::varint(1) . "\x12\x00" . self::varint($count) . str_repeat("\x00", $count * 6) . "\x00" . self::varint(0) . "\x00\x00\x00\x00";
		}
		return $payload;
	}

	private static function transaction(int $actions) : string{
		return "\x00\x00\x00" . self::varint($actions) . str_repeat("\x00\x00\x00\x00" . str_repeat("\x00", 16), $actions);
	}

	private static function skin(int $animations, int $pieces, int $tints) : string{
		$uuid = Uuid::fromString("00000000-0000-4000-8000-000000000000");
		$out = new ByteBufferWriter();
		CommonTypes::putSkin($out, new SkinData(
			skinId: "test",
			resourcePatch: "{}",
			skinImage: new SkinImage(32, 64, str_repeat("\x00", 8192)),
			animations: array_fill(0, $animations, new SkinAnimation(new SkinImage(0, 0, ""), SkinAnimation::TYPE_HEAD, 0.0, 0)),
			personaPieces: array_fill(0, $pieces, new PersonaSkinPiece("", 0, $uuid, true, "")),
			pieceTintColors: array_fill(0, $tints, new PersonaPieceTintColor("", array_fill(0, PersonaPieceTintColor::COLOR_COUNT, 0)))
		));
		return $out->getData();
	}

	/**
	 * @return \Generator<string, array{\Closure(ByteBufferReader) : void, \Closure(int) : string, int}>
	 */
	public static function listProvider() : \Generator{
		$packet = static fn(DataPacket $packet) : \Closure => static function(ByteBufferReader $in) use ($packet) : void{
			$packet->decode($in);
		};
		$header = static fn(int $id) : string => self::varint($id);

		yield "text parameters" => [
			$packet(new TextPacket()),
			static fn(int $n) : string => $header(TextPacket::NETWORK_ID) . self::text($n),
			TextPacket::MAX_PARAMETERS
		];
		yield "input flags" => [
			$packet(new PlayerAuthInputPacket()),
			static fn(int $n) : string => $header(PlayerAuthInputPacket::NETWORK_ID) . self::authInput($n, 0),
			PlayerAuthInputFlags::NUMBER_OF_FLAGS
		];
		yield "block actions" => [
			$packet(new PlayerAuthInputPacket()),
			static fn(int $n) : string => $header(PlayerAuthInputPacket::NETWORK_ID) . self::authInput(0, $n),
			PlayerAuthInputPacket::MAX_BLOCK_ACTIONS
		];
		yield "stack requests" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequests($n),
			ItemStackRequestPacket::MAX_REQUESTS
		];
		yield "stack request actions" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequest(str_repeat("\x11\x00", $n), $n, 0),
			ItemStackRequest::MAX_ACTIONS
		];
		yield "stack request filter strings" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequest("", 0, $n),
			ItemStackRequest::MAX_FILTER_STRINGS
		];
		yield "crafting results" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequest("\x12\x00" . self::varint($n) . str_repeat("\x00", $n * 6) . "\x00", 1, 0),
			DeprecatedCraftingResultsStackRequestAction::MAX_RESULTS
		];
		yield "auto craft ingredients" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequest("\x0b\x00\x00\x00" . self::varint($n) . str_repeat("\x00", $n * 4), 1, 0),
			CraftRecipeAutoStackRequestAction::MAX_INGREDIENTS
		];
		yield "results listed by a whole packet" => [
			$packet(new ItemStackRequestPacket()),
			static fn(int $n) : string => $header(ItemStackRequestPacket::NETWORK_ID) . self::stackRequestsWithResults($n),
			ItemStackRequestPacket::MAX_LISTED_ITEMS
		];
		yield "transaction actions" => [
			$packet(new InventoryTransactionPacket()),
			static fn(int $n) : string => $header(InventoryTransactionPacket::NETWORK_ID) . self::transaction($n),
			TransactionData::MAX_ACTIONS
		];
		$skin = static function(ByteBufferReader $in) : void{
			CommonTypes::getSkin($in);
		};
		yield "skin animations" => [$skin, static fn(int $n) : string => self::skin($n, 0, 0), SkinData::MAX_LIST_LENGTH];
		yield "persona pieces" => [$skin, static fn(int $n) : string => self::skin(0, $n, 0), SkinData::MAX_LIST_LENGTH];
		yield "piece tint colors" => [$skin, static fn(int $n) : string => self::skin(0, 0, $n), SkinData::MAX_LIST_LENGTH];
	}

	/**
	 * @phpstan-param \Closure(ByteBufferReader) : void $decode
	 * @phpstan-param \Closure(int) : string            $encode
	 */
	#[DataProvider('listProvider')]
	public function testAListAtTheLimitIsRead(\Closure $decode, \Closure $encode, int $limit) : void{
		$in = new ByteBufferReader($encode($limit));
		$decode($in);

		self::assertSame(0, $in->getUnreadLength());
	}

	/**
	 * @phpstan-param \Closure(ByteBufferReader) : void $decode
	 * @phpstan-param \Closure(int) : string            $encode
	 */
	#[DataProvider('listProvider')]
	public function testAListOverTheLimitIsRefused(\Closure $decode, \Closure $encode, int $limit) : void{
		$this->expectException(PacketDecodeException::class);
		$decode(new ByteBufferReader($encode($limit + 1)));
	}

	public function testATransactionOfTheLargestSizeKeepsItsActions() : void{
		$packet = new InventoryTransactionPacket();
		$packet->decode(new ByteBufferReader(self::varint(InventoryTransactionPacket::NETWORK_ID) . self::transaction(TransactionData::MAX_ACTIONS)));

		self::assertInstanceOf(NormalTransactionData::class, $packet->trData);
		self::assertCount(TransactionData::MAX_ACTIONS, $packet->trData->getActions());
	}
}
