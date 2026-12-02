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

namespace pocketmine\network\mcpe\protocol\types\attribute;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

/**
 * @see AttributeEnvironment
 */
final class AttributeValueLighting extends AttributeValue{
	public const ID = AttributeValueType::LIGHTING;

	public const OPERATION_OVERRIDE = "override";
	public const OPERATION_ALPHA_BLEND = "alpha_blend";

	public function __construct(
		private ?float $sunIlluminance,
		private ?AttributeValueColorValue $sunColor,
		private ?float $moonIlluminance,
		private ?AttributeValueColorValue $moonColor,
		private ?float $orbitalOffsetDegrees,
		private ?float $flashIlluminance,
		private ?AttributeValueColorValue $flashColor,
		private ?float $emissiveDesaturation,
		private ?float $ambientIlluminance,
		private ?AttributeValueColorValue $ambientColor,
		private ?float $skyIntensity,
		private string $operation = self::OPERATION_OVERRIDE,
	){}

	public function getTypeId() : int{
		return self::ID;
	}

	public function getSunIlluminance() : ?float{ return $this->sunIlluminance; }

	public function getSunColor() : ?AttributeValueColorValue{ return $this->sunColor; }

	public function getMoonIlluminance() : ?float{ return $this->moonIlluminance; }

	public function getMoonColor() : ?AttributeValueColorValue{ return $this->moonColor; }

	public function getOrbitalOffsetDegrees() : ?float{ return $this->orbitalOffsetDegrees; }

	public function getFlashIlluminance() : ?float{ return $this->flashIlluminance; }

	public function getFlashColor() : ?AttributeValueColorValue{ return $this->flashColor; }

	public function getEmissiveDesaturation() : ?float{ return $this->emissiveDesaturation; }

	public function getAmbientIlluminance() : ?float{ return $this->ambientIlluminance; }

	public function getAmbientColor() : ?AttributeValueColorValue{ return $this->ambientColor; }

	public function getSkyIntensity() : ?float{ return $this->skyIntensity; }

	public function getOperation() : string{ return $this->operation; }

	public static function read(ByteBufferReader $in) : self{
		$sunIlluminance = CommonTypes::readOptional($in, LE::readFloat(...));
		$sunColor = CommonTypes::readOptional($in, AttributeValueColorValue::readRgb(...));
		$moonIlluminance = CommonTypes::readOptional($in, LE::readFloat(...));
		$moonColor = CommonTypes::readOptional($in, AttributeValueColorValue::readRgb(...));
		$orbitalOffsetDegrees = CommonTypes::readOptional($in, LE::readFloat(...));
		$flashIlluminance = CommonTypes::readOptional($in, LE::readFloat(...));
		$flashColor = CommonTypes::readOptional($in, AttributeValueColorValue::readRgb(...));
		$emissiveDesaturation = CommonTypes::readOptional($in, LE::readFloat(...));
		$ambientIlluminance = CommonTypes::readOptional($in, LE::readFloat(...));
		$ambientColor = CommonTypes::readOptional($in, AttributeValueColorValue::readRgb(...));
		$skyIntensity = CommonTypes::readOptional($in, LE::readFloat(...));
		$operation = CommonTypes::getString($in);

		return new self(
			$sunIlluminance,
			$sunColor,
			$moonIlluminance,
			$moonColor,
			$orbitalOffsetDegrees,
			$flashIlluminance,
			$flashColor,
			$emissiveDesaturation,
			$ambientIlluminance,
			$ambientColor,
			$skyIntensity,
			$operation
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::writeOptional($out, $this->sunIlluminance, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->sunColor, AttributeValueColorValue::writeRgb(...));
		CommonTypes::writeOptional($out, $this->moonIlluminance, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->moonColor, AttributeValueColorValue::writeRgb(...));
		CommonTypes::writeOptional($out, $this->orbitalOffsetDegrees, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->flashIlluminance, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->flashColor, AttributeValueColorValue::writeRgb(...));
		CommonTypes::writeOptional($out, $this->emissiveDesaturation, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->ambientIlluminance, LE::writeFloat(...));
		CommonTypes::writeOptional($out, $this->ambientColor, AttributeValueColorValue::writeRgb(...));
		CommonTypes::writeOptional($out, $this->skyIntensity, LE::writeFloat(...));
		CommonTypes::putString($out, $this->operation);
	}
}
