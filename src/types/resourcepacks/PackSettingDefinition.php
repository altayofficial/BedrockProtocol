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

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

abstract class PackSettingDefinition{

	abstract public function getTypeId() : PackSettingDefinitionType;

	abstract protected function writeFields(ByteBufferWriter $out) : void;

	public function write(ByteBufferWriter $out) : void{
		Byte::writeUnsigned($out, $this->getTypeId()->value);
		$this->writeFields($out);
	}

	public static function read(ByteBufferReader $in) : self{
		return match(PackSettingDefinitionType::fromPacket(Byte::readUnsigned($in))){
			PackSettingDefinitionType::LABEL => LabelPackSettingDefinition::read($in),
			PackSettingDefinitionType::SLIDER => SliderPackSettingDefinition::read($in),
			PackSettingDefinitionType::TOGGLE => TogglePackSettingDefinition::read($in),
			PackSettingDefinitionType::DROPDOWN => DropdownPackSettingDefinition::read($in),
			PackSettingDefinitionType::MULTISELECT => MultiSelectPackSettingDefinition::read($in),
		};
	}
}
