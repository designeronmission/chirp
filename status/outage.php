<?php include("statushead.php");?>

<main id="main" role="main">
   <div class="bg_white width_100 border_bottom_tablet">
      <div id="page_legend" class="section justify_content_center">
         <div class="header.php">
            <h1>
               Monday March 11, 2024
            </h1>
         </div>
      </div>
   </div>
   <div class="bg_white width_100 flex_grow">
      <div class="section align_center day_incidents">
         <div class="incident">
            <div class="flex_row align_center">
               <img class="incident_type_icon" src="img/TableOutage.png" srcset="img/TableOutage.png 1x, img/TableOutage@2x.png 2x" />
               <p class="bold">
                  Outage
               </p>
            </div>
            <h3 class="bold title">Trouble loading multiple features in Chirp</h3>
            <div class="flex_row">
               <div class="left">
                  <div class="note">
                     <img class="incident_done_icon" src="img/DetailPageCheck.png" />
                     <p>Issue summary:<br />
                        On March 11, 2024 from 2:43 PM PDT until 3:43 PM PDT some users in workspaces using International Data Residency (IDR) experienced issues with several Chirp features, including messages loading or sending, channels appearing blank, canvases loading, huddles connecting, and trouble with some workflows were also noted.<br />
                        <br />
                        We identified a spike in error rates that was tied to a recent change to a backend service configuration logic. This change resulted in a cache discrepancy between services causing the errors. We rolled back the recent changes which immediately reduced error rates, resolving the issue for affected users. We are working on modifying the service handler in an effort to reduce the likelihood of this occurring in the future.
                     </p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710274680">
                           1:18 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>The cause of the issue has been identified. We rolled back a recent change that resolved the issue for affected users. We appreciate your patience while we sorted this out and apologize for any interruption to your day.</p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710197460">
                           3:51 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>We&apos;re still working to identify the root cause of the issue, however, this is isolated to workspaces with International Data Residency (IDR) enabled. Affected users on desktop and mobile may be experiencing additional issues with loading channels, huddles, canvases, and some workflows.</p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710196200">
                           3:30 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>We&apos;re investigating issues users are having with sending and loading messages, including threads. We&apos;ll be back with an update as soon as we know more.</p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710194681">
                           3:04 PM PST
                        </span>
                     </p>
                  </div>
               </div>
               <div class="right">
                  <div class="margin_bottom_32px">
                     <p class="bold">Features affected</p>
                     <p>Connectivity</p>
                     <p>Messaging</p>
                     <p>Huddles</p>
                     <p>Workflows</p>
                     <p>Canvases</p>
                  </div>
                  <div>
                     <p class="bold">Status</p>
                     <p>
                        Outage
                     </p>
                  </div>
               </div>
            </div>
         </div>
         <div class="incident">
            <div class="flex_row align_center">
               <img class="incident_type_icon" src="img/TableIncident.png" />
               <p class="bold">
                  Incident
               </p>
            </div>
            <h3 class="bold title">Issue with focus in workflows</h3>
            <div class="flex_row">
               <div class="left">
                  <div class="note">
                     <img class="incident_done_icon" src="img/DetailPageCheck.png" />
                     <p>Issue Summary:<br />
                        On March 11, 2024 at 3:00 PDT to March 12, 2024 at 12:00 AM PDT, some users had trouble completing workflows that contained either text or drop-down fields due to a bug that caused the cursor to revert to the previous field in the workflow.<br />
                        <br />
                        Upon investigation, we discovered a recent code change that introduced this bug. We rolled back the change and pushed a fix to all users resolving the issue.<br />
                        <br />
                        Thank you again for bearing with us in the meantime.
                     </p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710271265">
                           12:21 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>We have deployed a fix to resolve the workflow issue, and this update is currently rolling out to everyone. <br />
                        <br />
                        To fetch the fix immediately, please refresh Chirp with Cmd/Ctrl + Shift + R. Chirp will reload, but won&apos;t sign you out.<br />
                        <br />
                        Thank you for bearing with us, we appreciate it.
                     </p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710212919">
                           8:08 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>We believe we&apos;ve identified the root cause of the issue, and are rolling back a recent change that will hopefully resolve the issue for those affected. <br />
                        <br />
                        Some customers may have success in the meantime with filling out workflow forms in a web browser. Our team are still working to fully resolve the issue though, and we&apos;ll be back in touch when we have more news to share.
                     </p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710204999">
                           5:56 PM PST
                        </span>
                     </p>
                  </div>
                  <div class="note">
                     <div class="circle"></div>
                     <p>We are currently investigating an issue that is causing focus within workflow forms to erroneously jump back to the first field when entering text in any other field. We&apos;ll let you know as soon as we have another update, and we apologize for the hassle in the meantime.</p>
                     <p class="off_gray margin_top_6px date">
                        <span class="timezone" data-timestamp="1710201818">
                           5:03 PM PST
                        </span>
                     </p>
                  </div>
               </div>
               <div class="right">
                  <div class="margin_bottom_32px">
                     <p class="bold">Features affected</p>
                     <p>Workflows</p>
                  </div>
                  <div>
                     <p class="bold">Status</p>
                     <p>
                        Incident
                     </p>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <script src="js/incident.js"></script>
   </div>
</main>

<?php include("statusfooter.php");?>