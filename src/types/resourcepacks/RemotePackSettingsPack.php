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

namespace pocketmine\network\mcpe\protocol\types\resourcepacks;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\BoolPackSetting;
use pocketmine\network\mcpe\protocol\types\FloatPackSetting;
use pocketmine\network\mcpe\protocol\types\PackSetting;
use pocketmine\network\mcpe\protocol\types\PackSettingType;
use pocketmine\network\mcpe\protocol\types\StringArrayPackSetting;
use pocketmine\network\mcpe\protocol\types\StringPackSetting;
use Ramsey\Uuid\UuidInterface;
use function count;

final class RemotePackSettingsPack{

	/**
	 * @param PackSettingDefinition[]          $settingsDefinitions
	 * @param PackSetting[]                    $settingsValues
	 * @param RemotePackSettingsLocalization[] $localizationKeys
	 * @phpstan-param list<PackSettingDefinition>          $settingsDefinitions
	 * @phpstan-param list<PackSetting>                    $settingsValues
	 * @phpstan-param list<RemotePackSettingsLocalization> $localizationKeys
	 */
	public function __construct(
		private UuidInterface $packId,
		private string $packVersion,
		private string $contentId,
		private string $name,
		private string $description,
		private bool $isMarketplaceItem,
		private bool $isPlatformLocked,
		private bool $isAddon,
		private array $settingsDefinitions,
		private array $settingsValues,
		private array $localizationKeys
	){}

	public function getPackId() : UuidInterface{ return $this->packId; }

	public function getPackVersion() : string{ return $this->packVersion; }

	public function getContentId() : string{ return $this->contentId; }

	public function getName() : string{ return $this->name; }

	public function getDescription() : string{ return $this->description; }

	public function isMarketplaceItem() : bool{ return $this->isMarketplaceItem; }

	public function isPlatformLocked() : bool{ return $this->isPlatformLocked; }

	public function isAddon() : bool{ return $this->isAddon; }

	/**
	 * @return PackSettingDefinition[]
	 * @phpstan-return list<PackSettingDefinition>
	 */
	public function getSettingsDefinitions() : array{ return $this->settingsDefinitions; }

	/**
	 * @return PackSetting[]
	 * @phpstan-return list<PackSetting>
	 */
	public function getSettingsValues() : array{ return $this->settingsValues; }

	/**
	 * @return RemotePackSettingsLocalization[]
	 * @phpstan-return list<RemotePackSettingsLocalization>
	 */
	public function getLocalizationKeys() : array{ return $this->localizationKeys; }

	public static function read(ByteBufferReader $in) : self{
		$packId = CommonTypes::getUUID($in);
		$packVersion = CommonTypes::getString($in);
		$contentId = CommonTypes::getString($in);
		$name = CommonTypes::getString($in);
		$description = CommonTypes::getString($in);
		$isMarketplaceItem = CommonTypes::getBool($in);
		$isPlatformLocked = CommonTypes::getBool($in);
		$isAddon = CommonTypes::getBool($in);

		$settingsDefinitions = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$settingsDefinitions[] = PackSettingDefinition::read($in);
		}

		$settingsValues = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$settingName = CommonTypes::getString($in);
			$settingsValues[] = match(PackSettingType::fromPacket(VarInt::readUnsignedInt($in))){
				PackSettingType::FLOAT => FloatPackSetting::read($in, $settingName),
				PackSettingType::BOOL => BoolPackSetting::read($in, $settingName),
				PackSettingType::STRING => StringPackSetting::read($in, $settingName),
				PackSettingType::STRING_ARRAY => StringArrayPackSetting::read($in, $settingName),
			};
		}

		$localizationKeys = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$localizationKeys[] = RemotePackSettingsLocalization::read($in);
		}

		return new self(
			$packId,
			$packVersion,
			$contentId,
			$name,
			$description,
			$isMarketplaceItem,
			$isPlatformLocked,
			$isAddon,
			$settingsDefinitions,
			$settingsValues,
			$localizationKeys
		);
	}

	public function write(ByteBufferWriter $out) : void{
		CommonTypes::putUUID($out, $this->packId);
		CommonTypes::putString($out, $this->packVersion);
		CommonTypes::putString($out, $this->contentId);
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->description);
		CommonTypes::putBool($out, $this->isMarketplaceItem);
		CommonTypes::putBool($out, $this->isPlatformLocked);
		CommonTypes::putBool($out, $this->isAddon);

		VarInt::writeUnsignedInt($out, count($this->settingsDefinitions));
		foreach($this->settingsDefinitions as $definition){
			$definition->write($out);
		}

		VarInt::writeUnsignedInt($out, count($this->settingsValues));
		foreach($this->settingsValues as $setting){
			CommonTypes::putString($out, $setting->getName());
			VarInt::writeUnsignedInt($out, $setting->getTypeId()->value);
			$setting->write($out);
		}

		VarInt::writeUnsignedInt($out, count($this->localizationKeys));
		foreach($this->localizationKeys as $localization){
			$localization->write($out);
		}
	}
}
