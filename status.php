<?php

/**
 * @file status.php
 * @brief System status overview page for the mobile interface.
 * The live status panels refresh every two seconds without re-rendering the navigation or messages.
 */
require_once __DIR__ . '/config.php';
require_once PHP_DIR . 'php_functions.php';
require_once SYSTEM_DIR . 'system_status.php';

$status = new status();
$recording = $status->recording_status;
$partial = ($_GET['partial'] ?? '') === '1';
if ($partial) {
  header('Cache-Control: no-store');
}
if (!$partial):
  print_header('System Status');
?>

  <body>
    <?php
    show_status_navbar();
    show_messages();
    ?>
    <div id="mainDiv" class="w3-main" style="margin-left:0px">
      <div class="w3-content" style="max-width:1200px">
        <div class="w3-row w3-padding-32">
          <div class="w3-full w3-container">
            <h2 class="w3-text-deep-orange">System Status</h2>
            <a href="index.php" class="w3-button w3-black w3-round" style="font-size:1.1em;padding:8px 24px;">back to Jobs</a>
            <a href="channels.php" class="w3-button w3-black w3-round" style="font-size:1.1em;padding:8px 24px;">to Channels</a>
          </div>
        </div>
      <?php endif; ?>
      <div id="liveStatus">
        <?php if ($recording !== null): ?>
          <?php
          $next_job = $recording->get_time_to_next_job();
          $remaining = $recording->get_remaining_job_time();
          ?>
          <div class="w3-row-padding">
            <div class="w3-half w3-margin-bottom">
              <div class="w3-container w3-padding-16 w3-round w3-xlarge <?php echo $next_job === 0 ? 'w3-grey' : 'w3-orange'; ?>">
                <strong>Time to Next Job: <?php echo seconds_to_hh_mm_ss($next_job); ?></strong>
              </div>
            </div>
            <div class="w3-half w3-margin-bottom">
              <div class="w3-container w3-padding-16 w3-round w3-xlarge <?php echo $remaining === 0 ? 'w3-green' : 'w3-red'; ?>">
                <strong>Remaining Job Time: <?php echo seconds_to_hh_mm_ss($remaining); ?></strong>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <div class="w3-row-padding w3-padding-16">

          <?php if ($recording !== null): ?>
            <div class="w3-full w3-container w3-margin-bottom">
              <?php echo $recording->get_recording_status_html(); ?>
            </div>
          <?php endif; ?>

          <?php if ($status->adu_status !== null): ?>
            <div class="w3-half w3-container w3-margin-bottom">
              <?php echo $status->adu_status->get_adu_status_html(); ?>
            </div>
          <?php endif; ?>

          <?php if ($status->gps_status !== null): ?>
            <div class="w3-half w3-container w3-margin-bottom">
              <?php echo $status->gps_status->get_gps_status_html(); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <?php if (!$partial): ?>
      </div>
    </div>
    </div>
    <script>
      const statusContent = $("#liveStatus");

      function refreshStatusContent() {
        statusContent.load("status.php?partial=1 #liveStatus > *", function(_, result, xhr) {
          if (result === "error") {
            console.error("Could not refresh system status:", xhr.status, xhr.statusText);
          }
          setTimeout(refreshStatusContent, 2000);
        });
      }
      setTimeout(refreshStatusContent, 2000);
    </script>
  </body>

  </html>
<?php endif; ?>