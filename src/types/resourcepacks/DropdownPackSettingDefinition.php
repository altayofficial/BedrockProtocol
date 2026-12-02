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
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

final class DropdownPackSettingDefinition extends PackSettingDefinition{

	/**
	 * @param PackSettingDropdownOption[] $options
	 * @phpstan-param list<PackSettingDropdownOption> $options
	 */
	public function __construct(
		private string $name,
		private string $text,
		private array $options,
		private string $default
	){}

	public function getTypeId() : PackSettingDefinitionType{
		return PackSettingDefinitionType::DROPDOWN;
	}

	public function getName() : string{ return $this->name; }

	public function getText() : string{ return $this->text; }

	/**
	 * @return PackSettingDropdownOption[]
	 * @phpstan-return list<PackSettingDropdownOption>
	 */
	public function getOptions() : array{ return $this->options; }

	public function getDefault() : string{ return $this->default; }

	public static function read(ByteBufferReader $in) : self{
		$name = CommonTypes::getString($in);
		$text = CommonTypes::getString($in);
		$options = PackSettingDropdownOption::readList($in);
		$default = CommonTypes::getString($in);

		return new self($name, $text, $options, $default);
	}

	protected function writeFields(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->name);
		CommonTypes::putString($out, $this->text);
		PackSettingDropdownOption::writeList($out, $this->options);
		CommonTypes::putString($out, $this->default);
	}
}
