<?php
    include("config.php");
    include("commonfunctions.php");

    $fight = irpg_fight_from_query($_GET);
    if (!$fight) {
        $irpg_page_title = "Fight";
        include("header.php");
        echo "<h1>Error</h1><p><b>That fight could not be read.</b></p>\n";
        include("footer.php");
        return;
    }

    $left = array();
    $right = array();
    foreach ($fight['challengers'] as $name) $left[] = irpg_fight_fighter($irpg_db, $name);
    foreach ($fight['opponents'] as $name) $right[] = irpg_fight_fighter($irpg_db, $name);
    $leftWins = $fight['result'] === 'won';
    $cLabel = irpg_fight_side_label($fight['challengers']);
    $oLabel = irpg_fight_side_label($fight['opponents']);
    $verb = ($fight['dir'] === 'add') ? 'added to' : 'removed from';
    $clockText = duration($fight['clock']);
    if ($fight['kind'] === 'team') {
        $banner = $clockText." is ".$verb." their clocks.";
        $irpg_page_title = "Team battle";
        $kicker = "Team battle";
    } else {
        $banner = $clockText." is ".$verb." ".$fight['who']."'s clock.";
        $irpg_page_title = "Combat";
        $kicker = "Combat";
    }
    include("header.php");
?>
    <p class="sheet-kicker"><?php echo htmlentities($kicker); ?></p>
    <h1 class="fight-title"><?php echo htmlentities($cLabel); ?> <span>vs</span> <?php echo htmlentities($oLabel); ?></h1>
    <section class="arena<?php echo $fight['kind'] === 'team' ? " team" : ""; ?>"
      data-left-roll="<?php echo intval($fight['c_roll']); ?>"
      data-right-roll="<?php echo intval($fight['o_roll']); ?>">
      <div class="arena-stage">
<?php
    irpg_fight_side($left, $fight['c_roll'], $fight['c_power'], $leftWins, "left");
?>
        <div class="arena-mid" aria-hidden="true">
          <span class="arena-vs">vs</span>
          <div class="arena-streak"></div>
        </div>
<?php
    irpg_fight_side($right, $fight['o_roll'], $fight['o_power'], !$leftWins, "right");
?>
      </div>
      <p class="arena-banner"><?php echo htmlentities($banner); ?></p>
      <p class="arena-actions"><button type="button" class="arena-replay">Replay</button></p>
    </section>
    <script>
      (function () {
        var root = document.querySelector(".arena");
        if (!root) return;
        var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var nums = root.querySelectorAll(".roll-num");
        var token = 0;

        function showFinal() {
          Array.prototype.forEach.call(nums, function (el) {
            el.textContent = el.getAttribute("data-target");
          });
        }

        function count() {
          var id = ++token;
          var start = null;
          var delay = 800;
          var dur = 2400;
          Array.prototype.forEach.call(nums, function (el) { el.textContent = "0"; });
          function frame(ts) {
            if (id !== token) return;
            if (start === null) start = ts;
            var t = ts - start - delay;
            if (t < 0) {
              window.requestAnimationFrame(frame);
              return;
            }
            var p = Math.min(1, t / dur);
            Array.prototype.forEach.call(nums, function (el) {
              var target = parseInt(el.getAttribute("data-target"), 10) || 0;
              el.textContent = String(Math.round(target * p));
            });
            if (p < 1) window.requestAnimationFrame(frame);
          }
          window.requestAnimationFrame(frame);
        }

        function play() {
          token += 1;
          root.classList.remove("playing", "settled");
          if (reduced) {
            showFinal();
            root.classList.add("settled");
            return;
          }
          void root.offsetWidth;
          root.classList.add("playing");
          count();
        }

        var btn = root.querySelector(".arena-replay");
        if (btn) btn.addEventListener("click", play);
        play();
      })();
    </script>
<?php
    include("footer.php");

    function irpg_fight_fighter($db, $name) {
        $player = irpg_find_player($db, $name);
        if (!$player) {
            return array(
                'name' => $name,
                'class' => '',
                'level' => 0,
                'align' => 'n',
                'art' => 'art/hero.png',
            );
        }
        $align = $player['alignment'];
        if ($align !== 'g' && $align !== 'e') $align = 'n';
        return array(
            'name' => $player['user'],
            'class' => $player['class'],
            'level' => intval($player['level']),
            'align' => $align,
            'art' => irpg_hero_art($player['class']),
        );
    }

    function irpg_roll_pct($roll, $power) {
        if ($power <= 0) return 0;
        $pct = ($roll / $power) * 100;
        if ($pct < 0) return 0;
        if ($pct > 100) return 100;
        return round($pct, 2);
    }

    function irpg_fight_side($fighters, $roll, $power, $wins, $edge) {
        $state = $wins ? "is-winner" : "is-loser";
        $pct = irpg_roll_pct($roll, $power);
        echo "        <div class=\"arena-side arena-$edge $state\">\n";
        if ($wins) {
            echo "          <div class=\"arena-crown\" aria-hidden=\"true\">";
            echo "<svg viewBox=\"0 0 64 36\" width=\"52\" height=\"30\">";
            echo "<path fill=\"#e4d5a0\" d=\"M4 30 L12 12 L22 22 L32 4 L42 22 L52 12 L60 30 Z\"/>";
            echo "<rect x=\"6\" y=\"28\" width=\"52\" height=\"6\" rx=\"1\" fill=\"#f3e7c4\"/>";
            echo "</svg><span>Winner</span></div>\n";
        }
        echo "          <div class=\"arena-figures\">\n";
        echo "            <div class=\"arena-cast\">\n";
        foreach ($fighters as $fighter) {
            $align = $fighter['align'];
            echo "              <div class=\"arena-figure align-$align\">\n";
            echo "                <img src=\"".htmlentities($fighter['art'])."\" alt=\"\">\n";
            echo "              </div>\n";
        }
        echo "            </div>\n";
        echo "            <div class=\"arena-labels\">\n";
        foreach ($fighters as $fighter) {
            echo "              <div class=\"arena-label\">\n";
            echo "                <p class=\"arena-name\">".htmlentities($fighter['name'])."</p>\n";
            if ($fighter['class'] !== '') {
                echo "                <p class=\"arena-class\">level ".intval($fighter['level'])." ".htmlentities($fighter['class'])."</p>\n";
            }
            echo "              </div>\n";
        }
        echo "            </div>\n";
        echo "          </div>\n";
        echo "          <p class=\"arena-roll\"><span class=\"roll-num\" data-target=\"".intval($roll)."\">".intval($roll)."</span>";
        echo "<span class=\"roll-of\"> / ".intval($power)."</span></p>\n";
        echo "          <div class=\"roll-bar\" aria-hidden=\"true\"><i style=\"--roll-pct: ".$pct."%\"></i></div>\n";
        echo "        </div>\n";
        if (!$wins) {
            echo "        <div class=\"arena-burst burst-$edge\" aria-hidden=\"true\">";
            echo "<span></span><span></span><span></span><span></span>";
            echo "<span></span><span></span><span></span><span></span>";
            echo "</div>\n";
        }
    }
?>
