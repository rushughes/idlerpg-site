<?php
include("config.php");
include("commonfunctions.php");
$irpg_page_title = "World Map";
include("header.php");

function irpg_map_percent($value) {
    // Stored coordinates use the bot's 500-unit world. Stretch them to fill the frame.
    $span = 500;
    $pct = (floatval($value) / $span) * 100;
    if ($pct < 0) return 0;
    if ($pct > 100) return 100;
    return $pct;
}

$quest = array(
    'type' => 0,
    'text' => '',
    'stage' => 1,
    'p1' => array(0, 0),
    'p2' => array(0, 0),
    'names' => array(),
);
if (is_readable($irpg_qfile)) {
    $qfh = fopen($irpg_qfile, 'r');
    if ($qfh) {
        while (($qline = fgets($qfh, 1024)) !== false) {
            $qline = trim($qline);
            if ($qline === '') continue;
            $arg = explode(' ', $qline);
            if ($arg[0] === 'T') {
                array_shift($arg);
                $quest['text'] = implode(' ', $arg);
            } elseif ($arg[0] === 'Y') {
                $quest['type'] = intval($arg[1]);
            } elseif ($arg[0] === 'P' && count($arg) >= 5) {
                $quest['p1'] = array($arg[1], $arg[2]);
                $quest['p2'] = array($arg[3], $arg[4]);
            } elseif ($arg[0] === 'S') {
                $quest['stage'] = intval($arg[1]);
            } elseif (preg_match('/^P[1-4]$/', $arg[0]) && isset($arg[1]) && $arg[1] !== '') {
                $quest['names'][$arg[1]] = true;
            }
        }
        fclose($qfh);
    }
}

$places = array(
    array(35, 40, 'Denmark', 'The invading army of Denmark, led by the general Ronald Ashur.'),
    array(290, 65, 'Mountains of Qwok', 'The mountains of Qwok, where the troll Dokt\'r Wiii dwells.'),
    array(430, 60, 'Land of Qwok', 'The trade route to Qwok and their leader, Cuincey-Love Vikk\'l.'),
    array(155, 155, 'Jow Botzi territory', 'The tribe of Jow Botzi and their ancient magick.'),
    array(70, 315, 'Secret passage to Bharash', 'The passage guarded until the full moon has passed.'),
    array(50, 350, 'Great Shahlil mountains', 'The bandits on the roads through the Great Shahlil mountains.'),
    array(325, 270, 'Velvragh', 'The city the stolen relics are returned to.'),
    array(225, 415, 'Towers of Ankh-Allor', 'The towers of the sorceror Croocq.'),
    array(400, 475, 'T\'rnalvph', 'The dark lands to be explored and charted.'),
);

$players = irpg_load_players($irpg_db);
?>

<h1>World Map</h1>
<p class="map-note">Offline players are red, online players are blue, normal items are orange, and unique items are yellow.</p>

<div id="map" style="width: min(<?php echo intval($mapx); ?>px, 100%); aspect-ratio: <?php echo intval($mapx); ?> / <?php echo intval($mapy); ?>;">
<?php
foreach ($places as $place) {
    $left = irpg_map_percent($place[0]);
    $top = irpg_map_percent($place[1]);
    $edge = '';
    if ($left < 22) $edge .= ' edge-left';
    if ($left > 78) $edge .= ' edge-right';
    if ($top < 12) $edge .= ' edge-top';
    $content = htmlspecialchars($place[3]);
    echo "    <button type=\"button\" class=\"map-place".$edge."\" style=\"left:".$left."%;top:".$top."%\"";
    echo " data-bs-toggle=\"popover\" data-bs-html=\"true\" data-bs-trigger=\"hover focus\"";
    echo " title=\"".htmlspecialchars($place[2])."\"";
    echo " data-bs-content=\"".$content."\"";
    echo " aria-label=\"".htmlspecialchars($place[2])."\">";
    echo "<span>".htmlspecialchars($place[2])."</span></button>\n";
}

foreach ($players as $player) {
    $left = irpg_map_percent($player['x']);
    $top = irpg_map_percent($player['y']);
    $online = $player['online'] ? true : false;
    $bits = array(
        'Level '.intval($player['level']).' '.$player['class'],
        $online ? 'Online' : 'Offline',
        'Alignment: '.irpg_alignment_label($player['alignment']),
        'Item power '.intval($player['sum']),
    );
    if ($player['battle'] !== $player['sum']) {
        $bits[] = 'In battle: '.intval($player['battle']);
    }
    $bits[] = 'Position ['.intval($player['x']).', '.intval($player['y']).']';
    $bits[] = 'Next level '.duration($player['secs']);
    if ($quest['type'] && isset($quest['names'][$player['user']])) {
        $bits[] = 'Quest: '.$quest['text'];
        if ($quest['type'] == 2) {
            $goal = ($quest['stage'] == 1) ? $quest['p1'] : $quest['p2'];
            $bits[] = 'Current goal ['.intval($goal[0]).', '.intval($goal[1]).']';
        }
    } else {
        $bits[] = 'Not on a quest.';
    }
    $content = htmlspecialchars(implode('<br>', $bits));
    $href = 'playerview.php?player='.urlencode($player['user']);
    echo "    <a class=\"map-player".($online ? " online" : "")."\" style=\"left:".$left."%;top:".$top."%\"";
    echo " href=\"".htmlspecialchars($href)."\"";
    echo " data-bs-toggle=\"popover\" data-bs-html=\"true\" data-bs-trigger=\"hover focus\"";
    echo " title=\"".htmlspecialchars($player['user'])."\"";
    echo " data-bs-content=\"".$content."\"";
    echo " aria-label=\"".htmlspecialchars($player['user'])."\"></a>\n";
}

if (is_readable($irpg_itemdb)) {
    $itemfile = fopen($irpg_itemdb, 'r');
    if ($itemfile) {
        fgets($itemfile, 1024);
        while (($line = fgets($itemfile, 1024)) !== false) {
            $line = trim($line);
            if ($line === '') continue;
            $parts = explode("\t", $line);
            if (count($parts) < 4) continue;
            list($x, $y, $type, $level) = $parts;
            $left = irpg_map_percent($x);
            $top = irpg_map_percent($y);
            $unique = !is_numeric($level);
            $label = $type.' '.$level;
            $content = htmlspecialchars(($unique ? 'Unique' : 'Item').'<br>'.$type.'<br>Level '.$level);
            echo "    <button type=\"button\" class=\"map-item".($unique ? " unique" : "")."\" style=\"left:".$left."%;top:".$top."%\"";
            echo " data-bs-toggle=\"popover\" data-bs-html=\"true\" data-bs-trigger=\"hover focus\"";
            echo " title=\"".htmlspecialchars($label)."\"";
            echo " data-bs-content=\"".$content."\"";
            echo " aria-label=\"".htmlspecialchars($label)."\"></button>\n";
        }
        fclose($itemfile);
    }
}
?>
</div>

<?php include("footer.php"); ?>
