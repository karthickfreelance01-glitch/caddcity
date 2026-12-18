<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Category icons were seeded as "fa-gear" without the Font Awesome 6 style class,
 * so the navbar dropdown showed no icons. Prefix them with "fa-solid".
 */
return new class extends Migration
{
    public function up(): void
    {
        $styled = '/(^|\s)(fa-(solid|regular|brands|light|thin|duotone)|fas|far|fab|fal|fad)(\s|$)/';

        foreach (DB::table('course_categories')->get(['id', 'menu_icon', 'card_badge_icon']) as $row) {
            $update = [];
            foreach (['menu_icon', 'card_badge_icon'] as $col) {
                $val = trim((string) $row->$col);
                if ($val !== '' && ! preg_match($styled, $val)) {
                    $update[$col] = 'fa-solid '.$val;
                }
            }
            if ($update) {
                DB::table('course_categories')->where('id', $row->id)->update($update);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
