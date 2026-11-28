<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\EasterEggFind;
use App\Models\Group;
use App\Models\User;
use App\Support\EasterEggs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EasterEggTest extends TestCase
{
    use RefreshDatabase;

    public function test_group_members_see_the_secret_collection_and_others_do_not(): void
    {
        [$member] = $this->makeUsers();

        $this->actingAs($member)
            ->get(route('easter-eggs.index'))
            ->assertOk()
            ->assertSee('Секретная коллекция')
            ->assertSee('Пасхалка 01');

        $outsider = User::factory()->create([
            'role' => UserRole::Student,
            'consent_at' => now(),
            'consent_version' => '1.0',
        ]);

        $this->actingAs($outsider)->get(route('easter-eggs.index'))->assertNotFound();
    }

    public function test_hidden_egg_can_be_found_once_and_downloaded(): void
    {
        [$member] = $this->makeUsers();

        $this->actingAs($member)
            ->get(route('easter-eggs.download', 1))
            ->assertNotFound();

        $this->actingAs($member)
            ->postJson(route('easter-eggs.find', 1))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'egg' => 1,
                'title' => 'OnlineTranslator',
            ]);

        $this->assertDatabaseHas('easter_egg_finds', [
            'user_id' => $member->id,
            'egg' => 1,
            'source' => 'hidden',
        ]);

        $this->actingAs($member)
            ->get(route('easter-eggs.download', 1))
            ->assertOk()
            ->assertDownload('vektor-easter-egg-01.png');
    }

    public function test_course_egg_cannot_be_claimed_manually(): void
    {
        [$member] = $this->makeUsers();

        $this->actingAs($member)
            ->postJson(route('easter-eggs.find', 6))
            ->assertNotFound();

        $this->assertSame(0, EasterEggFind::query()->count());
    }

    public function test_course_eggs_unlock_by_progress_thresholds(): void
    {
        [$member] = $this->makeUsers();

        EasterEggs::syncCourse($member, ['done' => 19, 'total' => 100, 'percent' => 19.0]);
        $this->assertDatabaseMissing('easter_egg_finds', ['user_id' => $member->id, 'egg' => 6]);

        EasterEggs::syncCourse($member, ['done' => 20, 'total' => 100, 'percent' => 20.0]);
        $this->assertDatabaseHas('easter_egg_finds', [
            'user_id' => $member->id,
            'egg' => 6,
            'source' => 'course',
        ]);

        EasterEggs::syncCourse($member, ['done' => 95, 'total' => 100, 'percent' => 95.0]);
        $this->assertDatabaseHas('easter_egg_finds', ['user_id' => $member->id, 'egg' => 10]);
    }

    public function test_group_name_is_normalized(): void
    {
        $this->assertSame(
            EasterEggs::normalize('1ВР-2-26'),
            EasterEggs::normalize('  1вр 2 26 '),
        );
    }

    /**
     * @return array{0: User, 1: User}
     */
    private function makeUsers(): array
    {
        $group = Group::query()->create([
            'name' => '1ВР-2-26',
            'code' => '1VR-2-26',
            'course' => 2,
        ]);

        $member = User::factory()->create([
            'role' => UserRole::Student,
            'group_id' => $group->id,
            'consent_at' => now(),
            'consent_version' => '1.0',
        ]);

        return [$member, $group];
    }
}
