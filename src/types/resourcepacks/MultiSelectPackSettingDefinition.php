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
use function count;

final class MultiSelectPackSettingDefinition extends PackSettingDefinition{

	/**
	 * @param PackSettingDropdownOption[] $options
	 * @param string[]                    $defaults
	 * @phpstan-param list<PackSettingDropdownOption> $options
	 * @phpstan-param list<string>                    $defaults
	 */
	public function __construct(
		private string $name,
		private string $text,
		private array $options,
		private array $defaults,
		private string $selectionText = ""
	){}

	public function getTypeId() : PackSettingDefinitionType{
		return PackSettingDefinitionType::MULTISELECT;
	}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	/**
	 * @return PackSettingDropdownOption[]
	 * @phpstan-return list<PackSettingDropdownOption>
	 */
	public function getOptions() : array{ return $this->options; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getDefaults() : array{ return $this->defaults; }

	public function getSelectionText() : string{ return $this->selectionText; }

	public static function read(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);
		$options = PackSettingDropdownOption::readList($in);

		$defaults = [];
		for($i = 0, $count = VarInt::readUnsignedInt($in); $i < $count; ++$i){
			$defaults[] = CommonTypes::getString($in);
		}

		$selectionText = CommonTypes::getString($in);

		return new self($name, $text, $options, $defaults, $selectionText);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
		PackSettingDropdownOption::writeList($out, $this->options);

		VarInt::writeUnsignedInt($out, count($this->defaults));
		foreach($this->defaults as $default){
			CommonTypes::putString($out, $default);
		}

		CommonTypes::putString($out, $this->selectionText);
	}
}
