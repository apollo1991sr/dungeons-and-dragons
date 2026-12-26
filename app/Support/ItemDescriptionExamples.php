<?php

namespace App\Support;

class ItemDescriptionExamples
{
    /** @return list<string> */
    public static function all(): array
    {
        $groups = [
            'accent' => [
                'distance' => 'Дальність', 'radius' => 'Радіус', 'duration' => 'Тривалість',
                'saving-throws' => 'Кидки протидії', 'armour-class' => 'Рівень захисту',
                'attack-roll' => 'Кидки атаки', 'critical-hit' => 'Критичний удар',
                'check' => 'Перевірка', 'initiative' => 'Ініціатива', 'proficiency' => 'Спеціалізація',
                'resistance' => 'Опір', 'immunity' => 'Імунітет', 'vulnerability' => 'Вразливість',
                'limit' => 'Обмеження', 'weapon-range melee' => 'Атака ближнього бою',
            ],
            'link' => [
                'strength' => 'Сила', 'dexterity' => 'Спритність', 'constitution' => 'Статура',
                'intelligence' => 'Інтелект', 'wisdom' => 'Мудрість', 'charisma' => 'Харизма',
                'acrobatics' => 'Акробатика', 'stealth' => 'Непомітність',
                'sleight-of-hand' => 'Спритність рук', 'perception' => 'Відчуття',
                'action' => 'Дія', 'bonus-action' => 'Додаткова дія', 'reaction' => 'Реагування',
                'opportunity-attack glow' => 'Принагідна атака', 'movement-speed' => 'Швидкість руху',
                'help squared glow' => 'Допомога', 'dip squared glow' => 'Занурення', 'rage glow' => 'Лють',
                'rest short' => 'Короткий відпочинок', 'rest long' => 'Довгий відпочинок',
                'spell-slot' => 'Чарунка', 'speak-with-dead glow squared' => 'Розмова з мертвими',
                'beacon-of-hope squared glow' => 'Маяк надії', 'weapon-type longbows' => 'Довгі луки',
                'weapon-type shortbows' => 'Короткі луки', 'difficult-terrain' => 'Складний рельєф',
            ],
            'link nowrap' => [
                'burning' => 'Горіння', 'wet' => 'Намоклість', 'squared acid-condition' => 'Кислота',
                'blinded' => 'Сліпота', 'prone' => 'Повалення', 'poisoned' => 'Отруєння',
                'paralysed' => 'Параліч', 'restrained' => 'Знерухомлення', 'sleep' => 'Сон',
                'invisibility rounded' => 'Невидимість', 'hastened rounded' => 'Поспіх',
                'lethargic' => 'Млявість', 'charmed' => 'Причарування', 'frightened' => 'Переляк',
                'possessed' => 'Одержимість', 'incapacitated' => 'Недієздатність',
                'surprised' => 'Заскочений зненацька', 'downed' => 'Кидок протидії смерті',
            ],
            'healing' => ['hp' => 'Очки здоров’я', 'damage' => '2к4 + 2 ОЗ'],
            'temporary-healing' => ['temporary-hp' => '3 тимчасові очки здоров’я'],
        ];

        $examples = [
            '<span class="advantage"><span class="icon"></span> Перевага</span>',
            '<span class="disadvantage"><span class="icon"></span> Завада</span>',
            '<span class="link"><span class="icon buff squared"></span> Споживання</span> [<span class="icon bonus-action"></span>]',
            '<span class="link"><span class="icon throwing squared"></span> Метання</span> [<span class="icon action"></span>]',
            '<span class="link"><span class="icon buff squared glow"></span> Покриття</span> [<span class="icon bonus-action"></span>]',
            '<span class="accent"><span class="icon saving-throws"></span> Протидія</span>: <span class="link"><span class="icon dexterity"></span> Спритність</span> (СК 12)',
            '<span class="fire"><span class="icon dice dice1d6"></span> 1к6 <span class="icon damage"></span> вогняної шкоди</span>',
            '<span class="physical"><span class="icon dice dice1d8"></span> 1к8</span>',
        ];

        foreach ($groups as $wrapper => $labels) {
            foreach ($labels as $icon => $label) {
                $examples[] = '<span class="'.$wrapper.'"><span class="icon '.$icon.'"></span> '.$label.'</span>';
            }
        }

        $damage = [
            'fire' => 'вогняної', 'cold' => 'холодової', 'acid' => 'кислотної',
            'force' => 'силової', 'lightning' => 'блискавкової', 'thunder' => 'громової',
            'poison' => 'отрутної', 'necrotic' => 'некротичної', 'radiant' => 'променевої',
        ];
        foreach ($damage as $type => $label) {
            $examples[] = '<span class="'.$type.'">1к4 <span class="icon damage"></span> '.$label.' шкоди</span>';
        }
        foreach (['piercing' => 'колольної', 'slashing' => 'рубальної', 'bludgeoning' => 'забійної'] as $type => $label) {
            $examples[] = '<span class="physical">2 <span class="icon damage '.$type.'"></span> '.$label.' шкоди</span>';
        }

        return $examples;
    }
}
