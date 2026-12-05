<?php
    function duration($s) {
        $s = abs(intval($s));
        if ($s == 0) return "None";
        return sprintf("%d day%s, %02d:%02d:%02d",
                       $s/86400,intval($s/86400)==1?"":"s",
                       ($s%86400)/3600,($s%3600)/60,$s%60);
    }
    function cmp_level_asc($a,$b) { return cmp_level_desc($b,$a); }
    function cmp_level_desc($a,$b) {
        list(,,,$level1,,$time1)=explode("\t",trim($a));
        list(,,,$level2,,$time2)=explode("\t",trim($b));
        if ($level1 == $level2) return ($time1 <= $time2) ? -1 : 1;
        return ($level1 > $level2) ? -1 : 1;
    }
    function cmp_alignment_asc($a,$b) { return cmp_alignment_desc($b,$a); }
    function cmp_alignment_desc($a,$b) {
        list(,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,$a1)=explode("\t",trim($a));
        list(,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,$a2)=explode("\t",trim($b));
        if ($a1 == "g" || $a2 == "e") return -1;
        if ($a1 == "e" || $a2 == "g") return 1;
        return 0;
    }
    function cmp_isadmin_asc($a,$b) { return cmp_isadmin_desc($b,$a); }
    function cmp_isadmin_desc($a,$b) {
        list(,,$o1)=explode("\t",trim($a));
        list(,,$o2)=explode("\t",trim($b));
        return ($o1 > $o2) ? -1 : 1;
    }
    function cmp_ttl_asc($a,$b) { return cmp_ttl_desc($b,$a); }
    function cmp_ttl_desc($a,$b) {
        list(,,,,,$time1)=explode("\t",trim($a));
        list(,,,,,$time2)=explode("\t",trim($b));
        return ($time2 < $time1) ? -1 : 1;
    }
    function cmp_user_asc($a,$b) { return cmp_user_desc($b,$a); }
    function cmp_user_desc($a,$b) {
        list($u1)=explode("\t",trim($a));
        list($u2)=explode("\t",trim($b));
        return (strtolower($u1) > strtolower($u2)) ? -1 : 1;
    }
    function cmp_online_asc($a,$b) { return cmp_online_desc($b,$a); }
    function cmp_online_desc($a,$b) {
        list(,,,,,,,,$o1)=explode("\t",trim($a));
        list(,,,,,,,,$o2)=explode("\t",trim($b));
        return ($o1 > $o2) ? -1 : 1;
    }
    function cmp_idled_asc($a,$b) { return cmp_idled_desc($b,$a); }
    function cmp_idled_desc($a,$b) {
        list(,,,,,,,,,$i1)=explode("\t",trim($a));
        list(,,,,,,,,,$i2)=explode("\t",trim($b));
        return ($i1 > $i2) ? -1 : 1;
    }
    function cmp_created_asc($a,$b) { return cmp_created_desc($b,$a); }
    function cmp_created_desc($a,$b) {
        list(,,,,,,,,,,,,,,,,,,,$i1)=explode("\t",trim($a));
        list(,,,,,,,,,,,,,,,,,,,$i2)=explode("\t",trim($b));
        return ($i1 > $i2) ? -1 : 1;
    }
    function cmp_lastlogin_asc($a,$b) { return cmp_lastlogin_desc($b,$a); }
    function cmp_lastlogin_desc($a,$b) {
        list(,,,,,,,,,,,,,,,,,,,,$i1)=explode("\t",trim($a));
        list(,,,,,,,,,,,,,,,,,,,,$i2)=explode("\t",trim($b));
        return ($i1 > $i2) ? -1 : 1;
    }
    function cmp_uhost_asc($a,$b) { return cmp_uhost_desc($b,$a); }
    function cmp_uhost_desc($a,$b) {
        list(,,,,,,,$u1)=explode("\t",trim($a));
        list(,,,,,,,$u2)=explode("\t",trim($b));
        return (strtolower($u1) > strtolower($u2)) ? -1 : 1;
    }
    function cmp_pen_asc($a,$b) { return cmp_pen_desc($b,$a); }
    function cmp_pen_desc($a,$b) {
        list(,,,,,,,,,,,,$p1[0],$p1[1],$p1[2],$p1[3],$p1[4],$p1[5],
        $p1[6])=explode("\t",trim($a));
        list(,,,,,,,,,,,,$p2[0],$p2[1],$p2[2],$p2[3],$p2[4],$p2[5],
        $p2[6])=explode("\t",trim($b));
        $s1 = $s2 = 0;
        foreach ($p1 as $pen) $s1 += $pen;
        foreach ($p2 as $pen) $s2 += $pen;
        return ($s1 > $s2) ? -1 : 1;
    }
    function cmp_sum_asc($a,$b) { return cmp_sum_desc($b,$a); }
    function cmp_sum_desc($a,$b) {
        list(,,,,,,,,,,,,,,,,,,,,,$i1[0],$i1[1],$i1[2],$i1[3],$i1[4],$i1[5],
        $i1[6],$i1[7],$i1[8],$i1[9])=explode("\t",trim($a));
        list(,,,,,,,,,,,,,,,,,,,,,$i2[0],$i2[1],$i2[2],$i2[3],$i2[4],$i2[5],
        $i2[6],$i2[7],$i2[8],$i2[9])=explode("\t",trim($b));
        $s1 = $s2 = 0;
        foreach ($i1 as $item) { $s1 += $item; }
        foreach ($i2 as $item) $s2 += $item;
        return ($s1 > $s2) ? -1 : 1;
    }

    function irpg_uniques() {
        return array(
            'helm' => array(
                'a' => array(
                    'name' => "Mattt's Omniscience Grand Crown",
                    'slug' => 'mattt',
                    'flavor' => 'A crown that remembers every idle hour spent beneath it.',
                ),
            ),
            'tunic' => array(
                'b' => array(
                    'name' => "Res0's Protectorate Plate Mail",
                    'slug' => 'res0',
                    'flavor' => 'Plate forged to keep the realm standing while its wearer does nothing.',
                ),
            ),
            'amulet' => array(
                'c' => array(
                    'name' => "Dwyn's Storm Magic Amulet",
                    'slug' => 'dwyn',
                    'flavor' => 'Stormlight caught in a chain, patient as the one who wears it.',
                ),
            ),
            'weapon' => array(
                'd' => array(
                    'name' => "Jotun's Fury Colossal Sword",
                    'slug' => 'jotun',
                    'flavor' => 'A blade too large to swing on purpose. It swings anyway.',
                ),
                'e' => array(
                    'name' => "Drdink's Cane of Blind Rage",
                    'slug' => 'drdink',
                    'flavor' => 'A walking stick that strikes harder the less its bearer looks.',
                ),
                'g' => array(
                    'name' => "Jeff's Cluehammer of Doom",
                    'slug' => 'jeff',
                    'flavor' => 'A hammer that solves arguments by ending them.',
                ),
            ),
            'boots' => array(
                'f' => array(
                    'name' => "Mrquick's Magical Boots of Swiftness",
                    'slug' => 'mrquick',
                    'flavor' => 'Boots that hurry toward the next level while their owner stands still.',
                ),
            ),
            'ring' => array(
                'h' => array(
                    'name' => "Juliet's Glorious Ring of Sparkliness",
                    'slug' => 'juliet',
                    'flavor' => 'It sparkles enough to be seen from across the realm.',
                ),
            ),
        );
    }

    function irpg_slot_names() {
        return array('amulet','charm','helm','boots','gloves','ring','leggings','shield','tunic','weapon');
    }

    function irpg_item_tier($level, $unique) {
        if ($level <= 0) return 'empty';
        if ($unique) return 'unique';
        if ($level <= 14) return 'crude';
        if ($level <= 34) return 'sturdy';
        if ($level <= 59) return 'fine';
        if ($level <= 119) return 'exquisite';
        return 'mythic';
    }

    function irpg_tier_label($tier) {
        if ($tier === 'unique') return 'Legendary';
        if ($tier === 'empty') return 'Empty';
        return ucfirst($tier);
    }

    function irpg_parse_item($slot, $raw) {
        $raw = trim((string)$raw);
        $level = intval($raw);
        $suffix = '';
        if ($raw !== '' && ctype_alpha(substr($raw, -1))) {
            $suffix = strtolower(substr($raw, -1));
        }
        $uniques = irpg_uniques();
        $unique = null;
        if ($suffix !== '' && isset($uniques[$slot][$suffix])) {
            $unique = $uniques[$slot][$suffix];
        }
        $tier = irpg_item_tier($level, $unique);
        if ($tier === 'empty') $unique = null;
        $name = ($tier === 'unique') ? $unique['name'] : ucfirst($slot);
        return array(
            'slot' => $slot,
            'level' => $level,
            'suffix' => $suffix,
            'tier' => $tier,
            'unique' => $unique,
            'name' => $name,
        );
    }

    function irpg_item_art($item) {
        if ($item['tier'] === 'empty') return '';
        if ($item['tier'] === 'unique') {
            return 'art/uniques/'.$item['unique']['slug'].'.png';
        }
        $band = array('crude' => 1, 'sturdy' => 2, 'fine' => 3, 'exquisite' => 4, 'mythic' => 5);
        return 'art/items/'.$item['slot'].'-'.$band[$item['tier']].'.png';
    }

    function irpg_class_slug($class) {
        $slug = strtolower(trim((string)$class));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim($slug, '-');
    }

    function irpg_hero_art($class) {
        $slug = irpg_class_slug($class);
        if ($slug !== '') {
            $rel = 'art/heroes/'.$slug.'.png';
            if (is_file(__DIR__.'/'.$rel)) return $rel;
        }
        return 'art/hero.png';
    }

    function irpg_battle_power($sum, $alignment) {
        if ($alignment === 'e') return intval($sum * 0.9);
        if ($alignment === 'g') return intval($sum * 1.1);
        return intval($sum);
    }

    function irpg_alignment_label($alignment) {
        if ($alignment === 'e') return 'Evil';
        if ($alignment === 'n') return 'Neutral';
        return 'Good';
    }

    function irpg_crit_label($alignment) {
        if ($alignment === 'g') return '1 in 50';
        if ($alignment === 'e') return '1 in 20';
        return '1 in 35';
    }

    function irpg_public_uhost($uhost, $account) {
        global $hide_hostmasks;
        $uhost = (string)$uhost;
        if (isset($hide_hostmasks) && !$hide_hostmasks) return $uhost;
        $nick = ($account !== '') ? $account : '*';
        return $nick.'!*@*';
    }

    function irpg_parse_player_line($line) {
        $parts = explode("\t", trim($line));
        if (count($parts) < 32 || $parts[0] === '') return null;
        $slots = irpg_slot_names();
        $items = array();
        $sum = 0;
        foreach ($slots as $i => $slot) {
            $items[$slot] = irpg_parse_item($slot, $parts[21 + $i]);
            $sum += $items[$slot]['level'];
        }
        $penKeys = array('mesg','nick','part','kick','quit','quest','logout');
        $pen = array();
        foreach ($penKeys as $i => $key) {
            $pen[$key] = intval($parts[12 + $i]);
        }
        $alignment = $parts[31];
        return array(
            'user' => $parts[0],
            'isadmin' => $parts[2],
            'level' => intval($parts[3]),
            'class' => $parts[4],
            'secs' => intval($parts[5]),
            'uhost' => $parts[7],
            'online' => $parts[8],
            'idled' => intval($parts[9]),
            'x' => $parts[10],
            'y' => $parts[11],
            'pen' => $pen,
            'created' => intval($parts[19]),
            'lastlogin' => intval($parts[20]),
            'items' => $items,
            'alignment' => $alignment,
            'sum' => $sum,
            'battle' => irpg_battle_power($sum, $alignment),
        );
    }

    function irpg_load_players($path) {
        $players = array();
        if (!is_readable($path)) return $players;
        $fh = fopen($path, 'r');
        if (!$fh) return $players;
        fgets($fh, 8192);
        while (($line = fgets($fh, 8192)) !== false) {
            $player = irpg_parse_player_line($line);
            if ($player) $players[] = $player;
        }
        fclose($fh);
        return $players;
    }

    function irpg_find_player($path, $name) {
        if ($name === '' || !is_readable($path)) return null;
        $fh = fopen($path, 'r');
        if (!$fh) return null;
        fgets($fh, 8192);
        $found = null;
        $prefix = $name."\t";
        $len = strlen($prefix);
        while (($line = fgets($fh, 8192)) !== false) {
            if (strncmp($line, $prefix, $len) !== 0) continue;
            $found = irpg_parse_player_line($line);
            break;
        }
        fclose($fh);
        return $found;
    }

    function irpg_player_log($path, $name) {
        $rows = array();
        if ($name === '' || !is_readable($path)) return $rows;
        $fh = fopen($path, 'r');
        if (!$fh) return $rows;
        $spaced = " ".$name." ";
        $comma = " ".$name.", ";
        $start = $name." ";
        $possessive = $name."'s ";
        $startLen = strlen($start);
        $possLen = strlen($possessive);
        while (($line = fgets($fh, 8192)) !== false) {
            if (strpos($line, $spaced) !== false ||
                strpos($line, $comma) !== false ||
                strncmp($line, $start, $startLen) === 0 ||
                strncmp($line, $possessive, $possLen) === 0) {
                $rows[] = trim($line);
            }
        }
        fclose($fh);
        return $rows;
    }

    function irpg_log_kind($line, $name = '') {
        $text = strtolower($line);
        $who = strtolower($name);
        if (strpos($text, 'dropped their') !== false) return 'steal';
        if ($who !== '' && strpos($text, $who.' has dealt') !== false && strpos($text, 'critical strike') !== false) {
            return 'crit';
        }
        $good = ($who !== '' && strpos($text, "removed from {$who}'s clock") !== false);
        $bad = ($who !== '' && strpos($text, "added to {$who}'s clock") !== false);
        if ($good || $bad) {
            if (strpos($text, 'team battled') !== false) return $good ? 'teamwin' : 'teamloss';
            if (strpos($text, 'godsend') !== false) return 'godsend';
            if (strpos($text, 'calamity') !== false) return 'calamity';
            if (strpos($text, 'critical strike') !== false) return $good ? 'crit' : 'loss';
            if (strpos($text, 'hand of god') !== false || strpos($text, 'heavens') !== false) return 'hog';
            return $good ? 'win' : 'loss';
        }
        return 'note';
    }

    function irpg_nick_pattern() {
        return '[A-Za-z0-9_\\[\\]\\\\`^{}|-]{1,30}';
    }

    function irpg_parse_clock_seconds($text) {
        if (!preg_match('/^(\d+) days?, (\d{2}):(\d{2}):(\d{2})$/', $text, $m)) return null;
        $hours = intval($m[2]);
        $mins = intval($m[3]);
        $secs = intval($m[4]);
        if ($hours > 23 || $mins > 59 || $secs > 59) return null;
        return intval($m[1]) * 86400 + $hours * 3600 + $mins * 60 + $secs;
    }

    function irpg_fight_side_label($names) {
        if (count($names) === 1) return $names[0];
        return $names[0].', '.$names[1].', and '.$names[2];
    }

    function irpg_fight_names($raw, $count) {
        $raw = trim((string)$raw);
        $nick = irpg_nick_pattern();
        if ($count === 1) {
            if (!preg_match('/^'.$nick.'$/', $raw)) return null;
            return array($raw);
        }
        if (!preg_match('/^('.$nick.'), ('.$nick.'), and ('.$nick.')$/', $raw, $m)) return null;
        return array($m[1], $m[2], $m[3]);
    }

    function irpg_fight_uint($raw, $max) {
        if (!is_string($raw) && !is_int($raw)) return null;
        $raw = (string)$raw;
        if ($raw === '' || !ctype_digit($raw)) return null;
        $n = intval($raw);
        if ($n > $max) return null;
        return $n;
    }

    function irpg_parse_fight($line) {
        $line = trim((string)$line);
        if (preg_match('/^\[.*?\]\s*(.+)$/', $line, $stamp)) $line = $stamp[1];
        $nick = irpg_nick_pattern();
        $roll = '(\d+)\/(\d+)';
        $dur = '(\d+ days?, \d{2}:\d{2}:\d{2})';
        $kind = '';
        $result = '';
        $challengers = array();
        $opponents = array();
        $cRoll = $cPower = $oRoll = $oPower = 0;
        $clockText = '';
        $dirText = '';
        $who = '';

        $duel = '/^('.$nick.') \['.$roll.'\] has challenged ('.$nick.') \['.$roll.'\] in combat and (won|lost)! '.$dur.' is (added to|removed from) ('.$nick.')\'s clock\.$/';
        $grid = '/^('.$nick.') \['.$roll.'\] has come upon ('.$nick.') \['.$roll.'\] and (been defeated|taken them) in combat! '.$dur.' is (added to|removed from) ('.$nick.')\'s clock\.$/';
        $team = '/^('.$nick.'), ('.$nick.'), and ('.$nick.') \['.$roll.'\] have team battled ('.$nick.'), ('.$nick.'), and ('.$nick.') \['.$roll.'\] and (won|lost)! '.$dur.' is (added to|removed from) their clocks\.$/';

        if (preg_match($duel, $line, $m)) {
            $kind = 'duel';
            $challengers = array($m[1]);
            $cRoll = intval($m[2]);
            $cPower = intval($m[3]);
            $opponents = array($m[4]);
            $oRoll = intval($m[5]);
            $oPower = intval($m[6]);
            $result = $m[7];
            $clockText = $m[8];
            $dirText = $m[9];
            $who = $m[10];
        } elseif (preg_match($grid, $line, $m)) {
            $kind = 'duel';
            $challengers = array($m[1]);
            $cRoll = intval($m[2]);
            $cPower = intval($m[3]);
            $opponents = array($m[4]);
            $oRoll = intval($m[5]);
            $oPower = intval($m[6]);
            $result = ($m[7] === 'taken them') ? 'won' : 'lost';
            $clockText = $m[8];
            $dirText = $m[9];
            $who = $m[10];
        } elseif (preg_match($team, $line, $m)) {
            $kind = 'team';
            $challengers = array($m[1], $m[2], $m[3]);
            $cRoll = intval($m[4]);
            $cPower = intval($m[5]);
            $opponents = array($m[6], $m[7], $m[8]);
            $oRoll = intval($m[9]);
            $oPower = intval($m[10]);
            $result = $m[11];
            $clockText = $m[12];
            $dirText = $m[13];
        } else {
            return null;
        }

        $clock = irpg_parse_clock_seconds($clockText);
        if ($clock === null) return null;
        $dir = ($dirText === 'added to') ? 'add' : 'remove';
        if ($result === 'won' && $dir !== 'remove') return null;
        if ($result === 'lost' && $dir !== 'add') return null;
        if ($cRoll > $cPower || $oRoll > $oPower) return null;
        if ($kind === 'duel' && $who !== $challengers[0]) return null;

        return array(
            'kind' => $kind,
            'challengers' => $challengers,
            'c_roll' => $cRoll,
            'c_power' => $cPower,
            'opponents' => $opponents,
            'o_roll' => $oRoll,
            'o_power' => $oPower,
            'result' => $result,
            'clock' => $clock,
            'dir' => $dir,
            'who' => $who,
        );
    }

    function irpg_fight_url($fight) {
        $q = array(
            'kind' => $fight['kind'],
            'c' => irpg_fight_side_label($fight['challengers']),
            'cr' => $fight['c_roll'],
            'cp' => $fight['c_power'],
            'o' => irpg_fight_side_label($fight['opponents']),
            'or' => $fight['o_roll'],
            'op' => $fight['o_power'],
            'result' => $fight['result'],
            'clock' => $fight['clock'],
            'dir' => $fight['dir'],
        );
        if ($fight['kind'] === 'duel') $q['who'] = $fight['who'];
        return 'fight.php?'.http_build_query($q);
    }

    function irpg_fight_from_query($get) {
        $kind = isset($get['kind']) ? (string)$get['kind'] : '';
        if ($kind !== 'duel' && $kind !== 'team') return null;
        $count = ($kind === 'team') ? 3 : 1;
        $challengers = irpg_fight_names(isset($get['c']) ? $get['c'] : '', $count);
        $opponents = irpg_fight_names(isset($get['o']) ? $get['o'] : '', $count);
        if (!$challengers || !$opponents) return null;
        $cap = 1000000;
        $cRoll = irpg_fight_uint(isset($get['cr']) ? $get['cr'] : '', $cap);
        $cPower = irpg_fight_uint(isset($get['cp']) ? $get['cp'] : '', $cap);
        $oRoll = irpg_fight_uint(isset($get['or']) ? $get['or'] : '', $cap);
        $oPower = irpg_fight_uint(isset($get['op']) ? $get['op'] : '', $cap);
        $clock = irpg_fight_uint(isset($get['clock']) ? $get['clock'] : '', 86400 * 365 * 10);
        if ($cRoll === null || $cPower === null || $oRoll === null || $oPower === null || $clock === null) return null;
        if ($cRoll > $cPower || $oRoll > $oPower) return null;
        $result = isset($get['result']) ? (string)$get['result'] : '';
        $dir = isset($get['dir']) ? (string)$get['dir'] : '';
        if ($result !== 'won' && $result !== 'lost') return null;
        if ($dir !== 'add' && $dir !== 'remove') return null;
        if ($result === 'won' && $dir !== 'remove') return null;
        if ($result === 'lost' && $dir !== 'add') return null;
        $who = '';
        if ($kind === 'duel') {
            $who = isset($get['who']) ? (string)$get['who'] : '';
            if ($who !== $challengers[0]) return null;
        }
        return array(
            'kind' => $kind,
            'challengers' => $challengers,
            'c_roll' => $cRoll,
            'c_power' => $cPower,
            'opponents' => $opponents,
            'o_roll' => $oRoll,
            'o_power' => $oPower,
            'result' => $result,
            'clock' => $clock,
            'dir' => $dir,
            'who' => $who,
        );
    }
?>
