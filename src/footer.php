                </div>
            </div>
        </main>
        <footer class="footer mt-auto py-3 text-muted">
            <div class="container">
                <p class="small">Questions? Comments? Suggestions? Bugs? Naked pics? <a href="contact.php"><?php print $admin_email?></a> or <?php print $admin_nick?>@IRC.
    <?php
                $hitsdb="hits.db";
                if(isset($irpg_hitsdb) && file_exists($irpg_hitsdb)) {
                    $hitsdb=$irpg_hitsdb;
                }
                $hits = is_readable($hitsdb) ? file($hitsdb) : array();
                $fp = fopen($hitsdb, "w");
                $thispage = explode("/",$_SERVER['PHP_SELF']);
                $thispage = array_pop($thispage);
                $found = 0;
                if ($fp == false) {
                    echo "Error: could not open file hits.db.";
                }
                foreach ($hits as $line) {
                    list($page,$numhits,$date) = explode("\t",trim($line));
                    if ($page == $thispage) {
                        ++$numhits;
                        echo "            $numhits hits since $date";
                        $found = 1;
                    }
                    if ($fp) {
                        fwrite($fp,"$page\t$numhits\t$date\n");
                    }
                }
                if (!$found && $fp) {
                    echo "            1 hit since ".date("M j, Y",time());
                    fwrite($fp,$thispage."\t1\t".date("M j, Y",time())."\n");
                }
                if ($fp) fclose($fp);
    ?>
                </p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
        <script>
            document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (el) {
                new bootstrap.Popover(el, {
                    container: 'body',
                    html: true,
                    sanitize: true,
                    placement: 'top',
                    popperConfig: {
                        modifiers: [
                            {name: 'preventOverflow', options: {padding: 12}},
                            {name: 'flip', options: {padding: 12}}
                        ]
                    }
                });
            });
            var ttl = document.getElementById('ttl-clock');
            if (ttl) {
                var secs = parseInt(ttl.getAttribute('data-secs'), 10);
                var tick = window.setInterval(function () {
                    if (isNaN(secs) || secs <= 0) {
                        window.clearInterval(tick);
                        return;
                    }
                    secs -= 1;
                    if (secs <= 0) {
                        ttl.textContent = 'Leveling...';
                        window.clearInterval(tick);
                        window.setTimeout(function () { window.location.reload(); }, 1500);
                        return;
                    }
                    var days = Math.floor(secs / 86400);
                    var hours = Math.floor((secs % 86400) / 3600);
                    var mins = Math.floor((secs % 3600) / 60);
                    var rem = secs % 60;
                    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
                    ttl.textContent = days + ' day' + (days === 1 ? '' : 's') + ', ' + pad(hours) + ':' + pad(mins) + ':' + pad(rem);
                }, 1000);
            }
        </script>

    </body>
</html>
