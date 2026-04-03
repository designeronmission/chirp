<?php include("statushead.php"); ?>


<main id="main" role="main">
    <div class="bg_white width_100">
        <div id="current_status" class="section align_center justify_content_center">
            <div class="container">
                <img style="height: 110px;" src="img/Ok.png" srcset="img/Ok.png 1x, img/Ok.png 2x" />

                <h1 class="text_center width_100">Chirp is up and running</h1>
                <p class="medium text_center off_gray width_100">
                    Having trouble? <a href="#" class="underline">Troubleshoot connection issues</a> or email us at
                    <a href="mailto:feedback@chirp.digital" class="underline">feedback@chirp.digital</a>
                </p>
            </div>
        </div>
        <div id="services_legend" class="section justify_content_center">
            <div class="header.php">
                <h2 class="title bold">All Systems Operational</h2>
                <div class="legend flex_row align_center">
                    <div class="flex_row align_center">
                        <img src="img/TableCheck.png" />
                        <p class="tiny off_black">No Issues</p>
                    </div>
                    <div class="flex_row align_center">
                        <img src="img/TableMaintenance.png" />
                        <p class="tiny off_black">Maintenance</p>
                    </div>
                    <div class="flex_row align_center">
                        <img src="img/TableNotice.png" />
                        <p class="tiny off_black">Notice</p>
                    </div>
                    <div class="flex_row align_center">
                        <img src="img/TableIncident.png" />
                        <p class="tiny off_black">Incident</p>
                    </div>
                    <div class="flex_row align_center">
                        <img src="img/TableOutage.png" />
                        <p class="tiny off_black">Outage</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <div id="services">
                <div class="service header align_center">
                    <div class="flex_column clm">
                        <h5 class="bold">Connectivity <img src="img/TableCheck.png" style="float: right;" /></h5>

                        <p class="tiny">Balance Checks <span class="opt">Operational</span></p>
                        <p class="tiny">Account Aggregation (Accounts + Transactions) <span>Operational</span> <span class="opt">Operational</span></p>
                        <p class="tiny">Microdeposits <span class="opt">Operational</span></p>
                        <p class="tiny">Account Owner Verification <span class="opt">Operational</span></p>
                        <p class="tiny">Instant Account Verification <span class="opt">Operational</span></p>

                    </div>
                </div>
                <div class="service header align_center">
                    <div class="flex_column clm">
                        <h5 class="bold">Data <img src="img/TableCheck.png" style="float: right;" /></h5>

                        <p class="tiny">Data Enhancement <span class="opt">Operational</span></p>
                    </div>

                </div>
                <div class="service header align_center">
                    <div class="flex_column clm">
                        <h5 class="bold"> Experience <img src="img/TableCheck.png" style="float: right;" /></h5>

                        <p class="tiny">Mobile Banking <span class="opt">Operational</span></p>
                        <p class="tiny">Financial Wellness (PFM + Insights) <span class="opt">Operational</span></p>

                    </div>

                </div>
                <div class="service header align_center">
                    <div class="flex_column clm">
                        <h5 class="bold">API <img src="img/TableCheck.png" style="float: right;" /></h5>

                        <p class="tiny">Nexus API <span class="opt">Operational</span></p>
                        <p class="tiny">MDX RealTime API <span class="opt">Operational</span></p>
                        <p class="tiny">Platform API <span class="opt">Operational</span></p>
                        <p class="tiny">SSO API <span class="opt">Operational</span></p>
                    </div>
                </div>
            </div>
        </div>
        <div id="recent_incidents_legend" class="bg_white width">
            <div class="header section">
                <div class="flex_column">
                    <div class="flex_row flex_right align_center">
                        <div class="flex_row margin_right_25px uptime">
                            <div>
                                <p class="medium">Uptime for the current quarter:</p>
                            </div>
                            <div class="c-tooltip margin_left_5px">
                                <p class="medium">
                                    <span class="underline bold">
                                        100%
                                    </span>
                                </p>
                                <div class="c-tooltip__content v--north v--border-white">
                                    <p class="bold">How is uptime calculated?</p>
                                    <p>
                                        Chirp is a distributed platform and during any given incident it is rare for all Chirp teams to be affected. For this reason, we report our uptime as an average derived from the number of
                                        affected users.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- new html start -->


    <div class="section">
        <div class="col-md-6 card-holder">
            <div class="col-md-3 card-view">
                <div class="card-view-1">
                    <div class="text-1">1</div>
                    <p class="p-1">Upcoming Maintenances</p>
                </div>
            </div>
            <div class="col-md-3 card-view">
                <div class="card-view-1">
                    <div class="text-1">1</div>
                    <p class="p-1">Incidents Last 7 Days</p>
                </div>
            </div>
            <div class="col-md-3 card-view">
                <div class="card-view-1">
                    <div class="text-1">2</div>
                    <p class="p-1">Incidents Last 30 Days</p>
                </div>
            </div>
        </div>
    </div>
    <div class="section">
        <div class="col-md-6 next-sec">
            <h2 class="n-s">Scheduled Maintenance</h2>
            <div class="full-headings">
                <p>MX Scheduled Maintenance Notification | Yearly Production Site Switch | Wednesday, July 17th at 10:00 PM Mountain Time</p>
            </div>
        </div>
        <div class="col-md-6 next-cont">
            <div class="box-1">
                <div class="left-box">
                    <h1>Schedule</h1>
                </div>
                <div class="right-box">
                    <p class="b-p">July 17, 2024 22:00 - July 18, 2024 06:00 MDT<br>
                        July 18, 2024 04:00 - July 18, 2024 12:00 UTC
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 next-cont">
            <div class="box-1">
                <div class="left-box">
                    <h1>Components</h1>
                </div>
                <div class="right-box">
                    <p class="b-p">Connectivity, Data, Experience, API</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 next-cont">
            <div class="box-1">
                <div class="left-box">
                    <h1>Locations</h1>
                </div>
                <div class="right-box">
                    <p class="b-p">Mobile Banking, Financial Wellness (PFM + Insights), Nexus API, MDX RealTime API, Platform API, Balance Checks, Account Aggregation (Accounts + Transactions), SSO API, Data Enhancement, Microdeposits, Account Owner Verification, Instant Account Verification</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 next-cont">
            <div class="box-1">
                <div class="left-box">
                    <h1>Description</h1>
                </div>
                <div class="right-box">
                    <p class="b-p">MX utilizes multiple data centers in our production environment and routinely rotates which data center is live and which data center is a DR/standby site. MX will be promoting an existing data center as the live production site starting on Wednesday, July 17th, at 10:00 PM Mountain Time. During this time, traffic will be redirected to the newly promoted data center while the previously live data center completes any remaining requests or sessions.<br>
                        This Scheduled Maintenance event is expected to impact production services sporadically throughout the time window. We are working diligently to reduce any potential impact and as always, we encourage our partners to ensure that they have the most recent IP Addresses whitelisted as new requests will be serviced from alternate IP Addresses.<br>
                        To access the most recent IP List, please login to the MX Developer Portal and view the list of IP’s there.<br>
                        Special Note: This Scheduled Maintenance window is for a period of 8 hours.<br>
                        Overview:
                        Maintenance Begins: Wednesday, July 17th, at 10:00 PM Mountain Time
                        Maintenance Ends: Thursday, July 18th, at 06:00 AM Mountain Time
                        Environment(s) Impacted: Production
                        Products Impacted: All MX Production services will be migrated
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- new html end -->
</main>

<?php include("statusfooter.php");?>