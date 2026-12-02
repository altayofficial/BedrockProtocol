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
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use function count;

final class ShiftCollection{

	/**
	 * @param string[] $steps
	 * @phpstan-param list<string> $steps
	 */
	public function __construct(
		private string $collectionName,
		private array $steps
	){}

	public function getCollectionName() : string{ return $this->collectionName; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getSteps() : array{ return $this->steps; }

	public static function read(ByteBufferReader $in) : self{
		$collectionName = CommonTypes::getString($in);

		$steps = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$steps[] = CommonTypes::getString($in);
		}

		return new self($collectionName, $steps);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->collectionName);

		VarInt::writeUnsignedInt($out, count($this->steps));
		foreach($this->steps as $step){
			CommonTypes::putString($out, $step);
		}
	}
}
