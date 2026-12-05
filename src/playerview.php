<?php
    include("config.php");
    include("commonfunctions.php");

    $_GET['player'] = substr($_GET['player'],0,30);

    if ($_GET['player']=="") header('Location: http://'.$_SERVER['SERVER_NAME'].
        ($_SERVER['SERVER_PORT']!=80?':'.$_SERVER['SERVER_PORT']:'').$BASEURL.
        'players.php');

    $irpg_page_title = "Player Info: " . htmlentities($_GET['player']);
    $showmap = isset($_GET['showmap']) ? $_GET['showmap'] : "";
    $showall = isset($_GET['allmods']) && $_GET['allmods'] == 1;
    include("header.php");

    $player = irpg_find_player($irpg_db, $_GET['player']);
    if (!$player) {
        echo "<h1>Error</h1><p><b>No such user.</b></p>\n";
        include("footer.php");
        return;
    }

    $user = $player['user'];
    $class = htmlentities($player['class']);
    $online = $player['online'] ? true : false;
    $align = $player['alignment'];
    $alignClass = ($align === 'e') ? 'align-e' : (($align === 'n') ? 'align-n' : 'align-g');
    $log = irpg_player_log($irpg_mod, $user);
    $shown = $showall ? $log : array_slice($log, -8);
    $penSum = 0;
    foreach ($player['pen'] as $val) $penSum += $val;
    $listOrder = array('weapon','shield','helm','tunic','leggings','gloves','boots','amulet','ring','charm');
    $dollOrder = array('helm','amulet','charm','tunic','weapon','shield','leggings','gloves','ring','boots');
?>
    <p class="sheet-kicker">Character</p>
    <div class="sheet">
      <section class="sheet-panel">
        <h1 class="sheet-name"><?php echo htmlentities($user); ?></h1>
        <p class="sheet-class">level <?php echo intval($player['level']); ?> <?php echo $class; ?></p>
        <p class="presence<?php echo $online ? " online" : ""; ?>"><i></i><?php echo $online ? "Online" : "Offline"; ?></p>
        <p class="align-line"><b>Alignment:</b> <?php echo irpg_alignment_label($align); ?></p>
        <p class="ttl-label">Next level</p>
        <p class="ttl-clock" id="ttl-clock" data-secs="<?php echo intval($player['secs']); ?>"><?php echo duration($player['secs']); ?></p>
        <details class="account-details">
          <summary>Account</summary>
          <p>
            <?php if ($player['isadmin']) { ?>Admin<br><?php } ?>
            Host <?php echo htmlentities(irpg_public_uhost($player['uhost'], $user)); ?><br>
            Idled <?php echo duration($player['idled']); ?><br>
            Position [<?php echo htmlentities($player['x']); ?>,<?php echo htmlentities($player['y']); ?>]<br>
            Created <?php echo date("D M j H:i:s Y", $player['created']); ?><br>
            Last login <?php echo date("D M j H:i:s Y", $player['lastlogin']); ?><br>
            <a href="xml.php?player=<?php echo urlencode($user); ?>">XML</a>
          </p>
        </details>
      </section>

      <section class="sheet-panel doll-wrap <?php echo $alignClass; ?>">
        <div class="doll">
          <div class="figure">
            <img src="<?php echo htmlentities(irpg_hero_art($player['class'])); ?>" alt="">
          </div>
<?php
    foreach ($dollOrder as $slot) {
        irpg_slot_button($player['items'][$slot]);
    }
?>
        </div>
      </section>

      <section class="sheet-panel">
        <p class="power-label">Item power</p>
        <p class="power-num"><?php echo intval($player['sum']); ?></p>
        <p class="power-note">Battles roll from zero up to this sum.</p>
<?php if ($player['battle'] !== $player['sum']) { ?>
        <p class="battle-note">In battle: <?php echo intval($player['battle']); ?></p>
<?php } ?>
        <p class="battle-note">
<?php
        if ($align === 'g') echo "Good fights at +10% item power. Critical strike ".htmlentities(irpg_crit_label($align)).".";
        elseif ($align === 'e') echo "Evil fights at −10% item power. Critical strike ".htmlentities(irpg_crit_label($align)).".";
        else echo "Neutral fights at item power. Critical strike ".htmlentities(irpg_crit_label($align)).".";
?>
        </p>
        <ul class="gear-list">
<?php
    foreach ($listOrder as $slot) {
        $item = $player['items'][$slot];
        $tier = $item['tier'];
        echo "          <li class=\"tier-$tier\">";
        echo "<span class=\"item-slot\">".htmlentities(ucfirst($slot))."</span>";
        echo "<span class=\"item-level\">".($item['level'] > 0 ? intval($item['level']) : "—")."</span>";
        if ($tier === 'unique') {
            echo "<span class=\"item-name\">".htmlentities($item['name'])."</span>";
        } elseif ($tier === 'empty') {
            echo "<span class=\"item-name\">Empty</span>";
        } else {
            echo "<span class=\"item-name\">".htmlentities(irpg_tier_label($tier))."</span>";
        }
        echo "</li>\n";
    }
?>
        </ul>
      </section>
    </div>

<?php if (count($shown)) { ?>
    <section class="sheet-log">
      <h2><?php echo $showall ? "Character modifiers" : "Recent"; ?></h2>
<?php
    foreach ($shown as $line) {
        $kind = irpg_log_kind($line, $user);
        $fight = irpg_parse_fight($line);
        echo "      <p class=\"log-line log-$kind\">".htmlentities($line);
        if ($fight) {
            echo " <a class=\"log-watch\" href=\"".htmlentities(irpg_fight_url($fight))."\">Watch</a>";
        }
        echo "</p>\n";
    }
    if (!$showall && count($log) > count($shown)) {
        $href = "playerview.php?".http_build_query(array('player' => $user, 'allmods' => 1));
        echo "      <p><a href=\"".htmlentities($href)."\">View all character modifiers</a> (".count($log).")</p>\n";
    }
?>
    </section>
<?php } ?>

<?php if ($penSum > 0) { ?>
    <section class="sheet-penalties">
      <h2>Penalties</h2>
      <p>
<?php
    foreach ($player['pen'] as $key => $val) {
        if ($val <= 0) continue;
        echo "        ".htmlentities($key).": ".duration($val)."<br>\n";
    }
    echo "        <br>total: ".duration($penSum)."\n";
?>
      </p>
    </section>
<?php } ?>

    <section class="sheet-map">
      <h2>Map</h2>
<?php if ($showmap) { ?>
      <div id="map"><img src="makemap.php?player=<?php echo urlencode($user); ?>" alt="Map around <?php echo htmlentities($user); ?>"></div>
<?php } else {
        $href = "playerview.php?".http_build_query(array('player' => $user, 'showmap' => 1));
        echo "      <p><a href=\"".htmlentities($href)."\">Show map</a></p>\n";
      } ?>
    </section>
<?php
    include("footer.php");

    function irpg_slot_button($item) {
        $tier = $item['tier'];
        $slot = $item['slot'];
        $name = $item['name'];
        $parts = array(irpg_tier_label($tier));
        if ($item['level'] > 0) $parts[] = "Item level ".intval($item['level']);
        if ($tier === 'unique' && !empty($item['unique']['flavor'])) {
            $parts[] = $item['unique']['flavor'];
        }
        if ($tier === 'empty') $parts[] = "Nothing worn.";
        else $parts[] = "Counts toward item power.";
        $content = implode("<br>", $parts);
        $art = irpg_item_art($item);
        $label = $name.($item['level'] > 0 ? ", item level ".$item['level'] : ", empty");
        echo "          <button type=\"button\" class=\"slot slot-$slot tier-$tier\"";
        echo " aria-label=\"".htmlspecialchars($label)."\"";
        echo " data-bs-toggle=\"popover\" data-bs-html=\"true\" data-bs-trigger=\"hover focus click\"";
        echo " title=\"".htmlspecialchars($name)."\"";
        echo " data-bs-content=\"".htmlspecialchars($content)."\">";
        if ($art !== '') {
            echo "<img src=\"".htmlspecialchars($art)."\" alt=\"\">";
        }
        if ($item['level'] > 0) {
            echo "<span class=\"slot-level\">".intval($item['level'])."</span>";
        }
        echo "</button>\n";
    }
?>
