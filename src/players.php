<?php
    include("config.php");
    include("commonfunctions.php");
    $irpg_page_title = "Player Info";
    include("header.php");

    $players = irpg_load_players($irpg_db);
    usort($players, function ($a, $b) {
        if ($a['level'] === $b['level']) return $a['secs'] <=> $b['secs'];
        return $b['level'] <=> $a['level'];
    });
?>

  <h1>Roster</h1>
<?php if (!count($players)) { ?>
  <p>No characters are loaded.</p>
<?php } else { ?>
  <div class="roster">
    <div class="roster-head">
      <span></span>
      <span>Character</span>
      <span>Item power</span>
    </div>
<?php
    foreach ($players as $player) {
        $online = $player['online'] ? true : false;
        $href = "playerview.php?player=".urlencode($player['user']);
        echo "    <a class=\"roster-row".($online ? "" : " offline")."\" href=\"".htmlentities($href)."\">\n";
        echo "      <span class=\"presence".($online ? " online" : "")."\"><i></i></span>\n";
        echo "      <span class=\"roster-who\"><span class=\"roster-name\">".htmlentities($player['user'])."</span>";
        echo " <span class=\"roster-class\">level ".intval($player['level'])." ".htmlentities($player['class'])."</span></span>\n";
        echo "      <span class=\"roster-power\">".intval($player['sum'])."</span>\n";
        echo "    </a>\n";
    }
?>
  </div>
<?php } ?>

<?php include("footer.php")?>
