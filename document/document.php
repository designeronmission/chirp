<?php include("docheader.php");?>

<!-- main content -->
<div class="gx-main-content">
    <div class="flex flex-wrap justify-between items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]">

        <div class="w-full flex">
            <div class="gx-page-title gx-page-title-2 pb-[24px] px-[12px] flex justify-between md:flex-row flex-col w-full">
                <div class="gx-breadcrumb w-full flex md:flex-row flex-col justify-between md:items-center items-baseline">
                    <h5 class="m-0 text-[40px] font-bold text-[#000] leading-[1.2] res-1">Welcome to the Chirp Guide!</h5>
                    <ul class="md:mt-[0] mt-[5px] p-0 flex flex-row">
                        <li class="text-[18px] leading-[21px] trac king-[0.03rem] font-light relative primary-color resp-1">
                            <a href="../." class="text-[#777]">Home</a>
                        </li>
                        <li class="text-[18px] text-[#777] leading-[21px] tracking-[0.03rem] font-light relative primary-color resp-1"><a href="../guide" class="text-[#777]">Chirp Guide</a></li>
                        <li class="text-[18px] text-[#777] leading-[21px] tracking-[0.03rem] font-light relative primary-color resp-1"><a href="#" class="text-[#777]">Notification Guide</a></li>
                    </ul>
                </div>
            </div>
        </div>



        <div class="w-full flex sections">
            <div class="gx-side-overlay"></div>
            <div class="min-[1200px]:w-[25%] px-[12px] gx-topic">
                <div class="gx-card topic-sidebar sticky top-[94px] mb-[24px] bg-[#fff] rounded-[5px]">



                    <div class="gx-card-header p-[24px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                        <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">Introduction</h3>

                        <a href="javascript:void(0)" class="close-topic text-[17px] text-[#ff4f7f] leading-[1.2]"><i class="ri-close-line"></i></a>
                    </div>



                    <div class="gx-card-content gx-topic-list md:p-[24px] p-[15px]">
                        <nav>
                            <ul class="gx-sb-list">


                                <li class="gx-sb-item relative sb-drop-item py-[5px]">
                                    <a href="#gx_channel" class="gx-drop-toggle hover:text-[#5f6af5] pt-[12px] pb-[20px] left-head text-[14px] leading-[18px] font-semibold flex items-center border-b-[1px] border-solid border-[#eee]">
                                        <i class="ri-dashboard-3-line text-[19px] mr-[10px]"></i>
                                        <span class="condense">Notification Channels</span>
                                    </a>
                                </li>




                                <li class="gx-sb-item relative sb-drop-item py-[5px]">
                                    <a href="javascript:void(0)" class="gx-drop-toggle hover:text-[#5f6af5] pt-[12px] pb-[20px] left-head text-[14px] leading-[18px] font-semibold flex items-center border-b-[1px] border-solid border-[#eee]">

                                        <i class="ri-notification-4-fill text-[19px] mr-[10px]"></i>
                                        <span class="condense">Notification Types<i class="drop-arrow ri-arrow-down-s-line absolute right-[10px] text-[18px]"></i></span>
                                    </a>
                                    <ul class="gx-sb-drop pt-[12px] pl-0 condense">
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_balance" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>BALANCE</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_deposit" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>DEPOSIT</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_connection" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>ACC_CONNECTION_STATUS</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_request" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>REQUEST_STATUS</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_keyword" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>KEYWORD</a>
                                        </li>
                                    </ul>
                                </li>




                                <li class="gx-sb-item relative sb-drop-item py-[5px]">
                                    <a href="javascript:void(0)" class="gx-drop-toggle hover:text-[#5f6af5] pt-[12px] pb-[20px] left-head text-[14px] leading-[18px] font-semibold flex items-center border-b-[1px] border-solid border-[#eee]">
                                        <i class="ri-file-text-line text-[19px] mr-[10px]"></i>
                                        <span class="condense">Configure Notifications<i class="drop-arrow ri-arrow-down-s-line absolute right-[10px] text-[18px]"></i></span>
                                    </a>
                                    <ul class="gx-sb-drop pt-[12px] pl-0 condense">
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_entry" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>Entity Level Configuration</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_customer" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>Customer Level Notification</a>
                                        </li>
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_default" class="gx-page-link hover:text-[#5f6af5] drop py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>Add Defaults</a>
                                        </li>
                                        <!-- <li class="list pt-[5px] pl-[22px]">
                                                     <a href="#gx_img" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-record-circle-line text-[12px] mr-[10px]"></i>Contact Information and Support</a>
                                                 </li> -->
                                    </ul>
                                </li>



                                <li class="gx-sb-item relative sb-drop-item py-[5px]">
                                    <a href="javascript:void(0)" class="gx-drop-toggle hover:text-[#5f6af5] pt-[12px] pb-[20px] left-head text-[14px] leading-[18px] font-semibold flex items-center border-b-[1px] border-solid border-[#eee]">
                                        <i class="ri-open-source-line text-[19px] mr-[10px]"></i>
                                        <span class="condense">Notification Rules<i class="drop-arrow ri-arrow-down-s-line absolute right-[10px] text-[18px]"></i></span>
                                    </a>
                                    <ul class="gx-sb-drop pt-[12px] pl-0 condense">
                                        <li class="list pt-[5px] pl-[22px]">
                                            <a href="#gx_notification" class="gx-page-link drop hover:text-[#5f6af5] py-[12px] capitalize font-light bg-[#fff] left-head text-[13px] leading-[18px] flex items-center"><i class="ri-file-4-line text-[12px] mr-[10px]"></i>Notification Logs</a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="gx-sb-title mt-[30px] mb-[5px] uppercase text-[#bbb] text-[13px] leading-[21px] font-bold condense">Info</li>
                                <li class="gx-sb-item relative py-[5px]">
                                    <a href="#gx_contact" class="gx-page-link hover:text-[#5f6af5] p-[12px] capitalize font-normal bg-[#fff] left-head text-[14px] leading-[18px] flex items-center">
                                        <i class="ri-time-line text-[19px] mr-[10px]"></i><span class="condense"><span class="hover-title">Contact Information</span> </span>
                                    </a>
                                </li>



                                <li class="gx-sb-item relative pt-[5px]">
                                    <a href="#thanks" class="gx-page-link hover:text-[#5f6af5] p-[12px] capitalize font-normal bg-[#fff] left-head text-[14px] leading-[18px] flex items-center">
                                        <i class="ri-star-smile-line text-[19px] mr-[10px]"></i><span class="condense"><span class="hover-title">Thank You</span> </span>
                                    </a>
                                </li>

                                <li class="gx-sb-item relative pt-[5px]">
                                    <a href="../." class="gx-page-link hover:text-[#5f6af5] p-[12px] capitalize font-normal bg-[#fff] left-head text-[14px] leading-[18px] flex items-center">
                                        <i class="ri-star-smile-line text-[19px] mr-[10px]"></i><span class="condense"><span class="hover-title">Home</span> </span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="min-[1200px]:w-[75%] w-full px-[12px]">
                <!-- Introduction -->
                <div class="gx-block" id="gx_instructions">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center  ">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default heading-one">Introduction</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>

                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="intro">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2 resp-2">This documentation explains the integration and configuration for implementing Chirp Notifications.Chirp Notifications are a collection of financial activities Powered by Chirp's Instant Financial Verification product. </p>
                                <!-- <h1 class="text-[28px] font-bold text-[#000] leading-[1.2] mb-[8px]">Chirp Notifications are a collection of financial activities Powered by Chirp's Instant Financial Verification product.</h1> -->
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">Chirp Notifications can be configured for one or multiple Chirp Profiles. Please contact us via support@chirp.digital to find out more about how to configure Chirp Notifications and for any other questions regarding Chirp.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>




                <!--channel  -->


                <div class="gx-block" id="gx_channel">

                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default"> Notification Channels</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="#" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>

                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="intro">
                                <div class="flex flex-wrap mb-[-24px] mx-[-12px]">
                                    <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">DEPOSIT Currently there are two primary notification channels for configuring and receiving Chirp Notifications:<br>

                                        1.eMail<br>
                                        2.Webhooks<br>

                                        These two primary notification channels are not mutually exclusive so configure one or both of them based on the needs of your business workflow and processes eMail notifications are primarily used when there’s no integrated systems to receive and process the webhook notifications from Chirp.<br>
                                        Webhook Notifications are to be used with Chirp integrated partners and require a POST callback URL for sending payload notifications. The webhook provided should be configured to respond with an appropriate HTTP status code for status tracking and updates.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>











                <!-- Core Features -->



                <div class="gx-block" id="gx_balance">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default"> BALANCE</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="#" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>

                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="intro">
                                <div class="flex flex-wrap mb-[-24px] mx-[-12px]">
                                    <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">BALANCE sends notifications regarding the available balance in the connected financial institution accounts. Balance alerts will be sent only when the configured rules are met. Webhook Balance Notifications can be used by integrated partners to trigger customized workflows. For instance, if a balance notification rule is configured to send notifications when the account balance is less than $20, Chirp Notifications will be sent via each configured Notification Channel when any connected accounts balance is less than $20.</p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>











                <div class="gx-block" id="gx_deposit">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default"> DEPOSIT</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="#" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>

                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="intro">
                                <div class="flex flex-wrap mb-[-24px] mx-[-12px]">
                                    <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">DEPOSIT sends notifications regarding deposits that are recorded in the connected financial institution accounts. Deposit alerts will be sent only when the configured rules are met. Webhook Deposit Notifications can be used by integrated partners to trigger customized workflows. For instance, if a deposit notification rule is configured to send notifications when a new deposit greater than $70 is recorded in the account, Chirp Notifications will be sent via each configured Notification Channel when a new deposit greater than $70 is recorded in the connected accounts.</p>
                                    <img src="assets/img/1.jpg" class="common-img" />
                                </div>
                            </div>

                            <h3 style="padding-top: 20px; font-size: 20px; font-weight: 500;"> Webhook Deposit Notification:</h3>


                            <!-- Presentation code-->
                            <pre class="language-css m-b-24">
                    <code class="language-css">/*=== Typography ===*/
                        Sample Webhook Deposit Notification
                    {
                    "requestCode": "QLU0GU",
                    "type": "DEPOSIT",
                    "notificationId" : "XXXXXXYYYYYYZZZZZZ123456",
                    "payload" : {
                        allAccounts: [
                            {
                                accountName: 'Checking',
                                accountType: 'CHECKING',
                                accountGuid: 'ACT-XXXXXXXXXXXXXXXXXXXXX',
                                accountNumber: 'XXXXXXXXXX',
                                accountBalance: 1000,
                                currentBalance: 1000,
                                availableBalance: 1000,
                                depFilteredTrans: [
                                    {
                                        "category":"Transfer",
                                        "created_at":"2022-08-10T10:14:36Z",
                                        "date":"2022-08-09",
                                        "posted_at":"2022-08-10T12:00:00Z",
                                        "status":"POSTED",
                                        "top_level_category":"Transfer",
                                        "transacted_at":"2022-08-09T12:00:00Z",
                                        "type":"CREDIT",
                                        "updated_at":"2022-08-10T10:14:36Z",                                         		                            "account_guid":"ACT-XXXXXXXXXXXXXX",
                                        "account_id":"act-6744344",
                                        "amount":17.46,                                                                                       
                                        "category_guid":"CAT-XXXXXXXXXXXXX",
                                        "check_number_string":null,
                                        "currency_code":"USD",
                                        "description":"Transfer From Checking",
                                        "extended_transaction_type":"",
                                        "guid":"TRN-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
                                        "id":"transfer-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
                                        "is_expense":true,
                                        "is_fee":false,
                                        "is_income":false,
                                        "is_international":null,
                                        "is_recurring":null,
                                        "latitude":null,
                                        "localized_description":null,
                                        "localized_memo":null,
                                        "longitude":null,
                                        "member_guid":"MBR-XXXXXXXXXXXXXXXXXXXXXXXXXX",
                                        "member_is_managed_by_user":true,
                                        "memo":null,
                                        "merchant_category_code":0,
                                        "merchant_guid":null,
                                        "merchant_location_guid":null,
                                        "metadata":null,
                                        "original_description":"Savings Transfer from Checking",
                                        "user_guid":"USR-XXXXXXXXXXXXXXXXXXXXXXXXXX",
                                        "user_id":"XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
                                        "is_bill_pay":false,
                                        "is_direct_deposit":false,
                                        "is_overdraft_fee":false,
                                        "is_payroll_advance":false,
                                        "is_subscription":false,
                                        "categoryCode":"TRF",
                                        "parentCategoryCode":"TRF"
                                        }
                                ],
                                depositTransactionsAmount: 0
                            },
                        ],
                            totalDepositTransactions: [
                                {
                                    "category":"Transfer",
                                    "created_at":"2022-08-10T10:14:27Z",
                                    "date":"2022-08-09",
                                    "posted_at":"2022-08-10T12:00:00Z",
                                    "status":"POSTED",
                                    "top_level_category":"Transfer",
                                    "transacted_at":"2022-08-09T12:00:00Z",
                                    "type":"CREDIT",
                                    "updated_at":"2022-08-10T10:14:27Z",
                                    "account_guid":"ACT-XXXXXXXXXXXXXXXXXX",
                                    "account_id":"act-XXXXXXX",
                                    "amount":11.71,
                                    "category_guid":"CAT-XXXXXXXXXXXXXXXXXXXXXXXXXX",
                                    "check_number_string":null,
                                    "currency_code":"USD",
                                    "description":"Transfer",
                                    "extended_transaction_type":"",
                                    "guid":"TRN-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
                                    "id":"transfer-XXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
                                    "is_expense":true,
                                    "is_fee":false,
                                    "is_income":false,
                                    "is_international":null,
                                    "is_recurring":null,
                                    "latitude":null,
                                    "localized_description":null,
                                    "localized_memo":null,
                                    "longitude":null,
                                   "member_guid":"MBR-XXXXXXXXXXXXXXXXXXX",
                                    "member_is_managed_by_user":true,
                                    "memo":null,
                                    "merchant_category_code":0,
                                    "merchant_guid":null,
                                    "merchant_location_guid":null,
                                    "metadata":null,
                                    "original_description":"Transfer",
                                    "user_guid":"USR-XXXXXXXXXXXXXXXXXXXXXXX",
                                    "user_id":"XXXXXXXXXXXXXXXXXXXXXX",
                                    "is_bill_pay":false,
                                    "is_direct_deposit":false,
                                    "is_overdraft_fee":false,
                                    "is_payroll_advance":false,
                                    "is_subscription":false,
                                    "categoryCode":"TRF",
                                    "parentCategoryCode":"TRF"
                                    }
                            ],
                                totalDepositTransactionAmount: 106.26
                        
                    }
                    }</code>
                                    </pre>

                        </div>



                    </div>
                </div>
                <!-- Typography -->
                <div class="gx-block" id="gx_connection">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">ACC_CONNECTION_STATUS</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="typo m-b-24">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">ACC_CONNECTION_STATUS sends notifications regarding a persons’ financial institution connection status changes and updates. Account Connection Status has only one rule to configure which is REMOVED. The REMOVED rule is created to sends notifications when a persons’ accounts are disconnected from the financial institution. For instance, if a person changes their password, revokes OAuth access or closes the connected account with the financial institution, then the connection with their financial institution gets disconnected and the persons’ account data can no longer be accessed. Chirp Notifications will be sent via each configured Notification Channel when the account is no longer accessible with the financial institution.</p>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- JS Source Files -->
                <div class="gx-block" id="gx_request">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">REQUEST_STATUS</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="source">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">REQUEST_STATUS sends notifications regarding the status of a request whenever there is an update. REQUEST_STATUS Notifications can be used by integrated partners in their customized workflows as needed. This notification type can be configured on entity, user and profile levels individually. If a configuration is added on an entity level, then notifications are sent for all requests created by users associated with the entity. Profile level configuration overrides entity level notifications for applicable requests. User level configuration overrides both entity and profile level notifications for applicable requests. Customer level notifications overrides all the levels for applicable requests.</p>
                                <!-- Presentation code -->

                            </div>
                        </div>
                    </div>
                </div>


                <!-- Starter Page -->
                <div class="gx-block" id="gx_keyword">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">KEYWORD</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="#" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>


                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="source">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2 "> KEYWORD type notifications can be utilized for notifying about specific transactions based on the match of the description to specified keywords. Keyword alerts will be sent only when the configured rules are met. For instance, if a keyword notification rule is configured to send notifications about transactions that contain any of the keywords that were configured, Chirp Notifications will be sent via each configured Notification Channel about transactions that have any of the configured keywords in the description.</p>
                                <!-- Presentation code -->

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Customization -->

                <!------------------------------------------------------------------ content ----------------------------------------------------------------->

                <!-- Icons -->
                <div class="gx-block" id="gx_entry">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">Entity Level Configuration</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="gx-icons">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">The Entity level configuration can be added under the Notification tab in the Notification Management page. The “Add Notification” button takes to a page where the notification details can be configured and saved as shown in the figure 3.5</b></p>
                                <img src="assets/img/entry-level.jpg" class="img-fluid" alt="Responsive image">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Code Preview -->
                <div class="gx-block" id="gx_customer">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">Customer Level Notification</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="preview-code">
                                <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">The Customer level configuration can be added either via the Create Notification option under the Actions menu for each request in the Request Management page(Request > Actions > Create Notification) as shown in the figure 2.1 or through the Add Customer Notification option under the Customer Notification tab in the Notification Management page(Settings > Notifications > Customer Notification > Add Customer Notification) as shown in the figure 2.2.</p>
                                <img src="assets/img/customer-level.jpg" class="img-fluid" alt="Responsive image">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Images -->
                <div class="gx-block" id="gx_default">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default">Add Defaults</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <h5 class="text-[20px] font-bold text-[#000] leading-[1.2] mb-[6px]">Adding Defaults in Email & Webhook Settings</h5>
                            <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">1.Dropdown Menu: On the Notification Management page either in Entity Notification and Customer Notification, locate the dropdown menu situated near the Add Notification button. From the dropdown menu, select the appropriate Type you wish to create a default email and webhook for.<br>

                                2. Type Selection: Upon selecting a specific Type, a new button named Add Default Email & Webhook will be dynamically added near the dropdown. Click on the button to trigger a popup window.
                                <br>
                                3. Setting Default Information: : In the popup, you'll find fields to set the default Email and Webhook information.
                                <br>
                                4. Save Default Settings: : After filling in the email and webhook details, save your changes. These settings will be automatically populated when creating notifications of the selected type.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="gx-block" id="gx_notification">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default"> Notification Rules</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">

                            <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">Each Notification type has rules that can be configured to determine when Chirp Notifications should be triggered and on which Notification Channel the notification should be sent.
                                Below are the rules available for each notification type</p>

                            <img src="assets/img/Chirp-Notification.png" class="img-fluid" alt="Responsive image">

                        </div>
                    </div>
                </div>






                <!-- contact -->
                <div class="gx-block" id="gx_contact">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px]">
                        <div class="gx-card-header header-575 md:p-[24px] p-[15px] border-b-[1px] border-solid border-[#eee] flex flex-row justify-between items-center">
                            <h3 class="m-0 text-[18px] leading-[1.2] text-[#000] font-bold capitalize flex items-center cursor-default"> Contact Information and Support</h3>
                            <div class="header-tools h-[30px] flex flex-row items-center justify-center">
                                <a href="javascript:void(0)" class="mr-[10px] gx-full-card w-[30px] h-[30px] flex items-center justify-center text-[#777] border-[1px] border-solid border-[#eee] rounded-[5px]">
                                    <i class="ri-fullscreen-line text-[#777]" title="Full Screen"></i>
                                </a>
                            </div>
                        </div>
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <p class="text-[14px] text-[#777] leading-[28px] tracking-[0.03rem] font-light mb-[16px] resp-2">For questions, feedback or support implementing Chirp please contact your account manager or contact us at <a href="support@chirp.digital">support@chirp.digital</a> or <a href="#">webform</a>.</p>

                        </div>
                    </div>
                </div>











                <!-- Thank You -->
                <div class="gx-block" id="thanks">
                    <div class="gx-card gx-page-block mb-[24px] bg-[#fff] rounded-[5px] flex items-center justify-center min-h-100">
                        <div class="gx-card-content md:p-[24px] p-[15px]">
                            <div class="w-full h-full flex flex-col items-center justify-center">


                                <img src="assets/img/thank-1.png" class="w-full max-w-[500px] mt-[30px]" alt="thanks">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



</main>

<?php include("docfooter.php"); ?>