<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReferenceTest extends TestCase
{
    public function test_home_links_to_searchable_class_and_icon_examples(): void
    {
        $this->get('/')->assertOk()->assertSee(route('reference'));

        $this->get(route('reference'))->assertOk()
            ->assertSee('text-semibold')
            ->assertSee('<i class="icon rest short"></i>')
            ->assertSee('<i class="icon dice dice1d6 fire"></i>')
            ->assertSee('<i class="icon damage fire"></i>')
            ->assertSee('<span class="advantage"><i class="icon"></i></span>')
            ->assertSee('dice/1d6_psychic.png')
            ->assertDontSee('dice/2d12_fire.png');
    }

    public function test_item_examples_show_the_rendered_label_and_copyable_markup(): void
    {
        $response = $this->get(route('reference'))->assertOk();

        foreach ([
            '<span class="link nowrap"><span class="icon burning"></span> Горіння</span>',
            '<span class="advantage"><span class="icon"></span> Перевага</span>',
            '<span class="fire"><span class="icon dice dice1d6"></span> 1к6 <span class="icon damage"></span> вогняної шкоди</span>',
        ] as $example) {
            $response->assertSee($example, false)->assertSee($example);
        }
    }
}
