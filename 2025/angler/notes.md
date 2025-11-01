
phisher@4rhdc6.onmicrosoft.com
PhishingAllTheTime19273!!

flag{928nzlasdu2}

```powershell
PS C:\Users\Peas> Get-MgUser

DisplayName       Id                                   Mail                              UserPrincipalName
-----------       --                                   ----                              -----------------
Adele Vance       a2f01482-575c-46ae-802a-267392b0cd8f AdeleV@4rhdc6.onmicrosoft.com     AdeleV@4rhdc6.onmicrosoft.com
Diego Siciliani   a3527d86-a02c-4cc4-af15-eb89a1825013 DiegoS@4rhdc6.onmicrosoft.com     DiegoS@4rhdc6.onmicrosoft.com
dk.admin          5d9935ef-a2cd-4a42-ad8b-63579a166ac0                                   dk.admin@4rhdc6.onmicrosoft.com
Grady Archie      eec05309-74b1-4e89-a379-9e2199ba9826 GradyA@4rhdc6.onmicrosoft.com     GradyA@4rhdc6.onmicrosoft.com
Henrietta Mueller 6b5d422b-3317-4193-9f38-37b3c700789f HenriettaM@4rhdc6.onmicrosoft.com HenriettaM@4rhdc6.onmicrosoft.com
Isaiah Langer     f1d16e98-cd61-41d8-afea-399b1a6e6323 IsaiahL@4rhdc6.onmicrosoft.com    IsaiahL@4rhdc6.onmicrosoft.com
jh.admin          8352a160-6b1b-4865-8f5d-71946a81f027                                   jh.admin@4rhdc6.onmicrosoft.com
Johanna Lorenz    38e85aa3-f8c4-417f-b59b-8163f332640d JohannaL@4rhdc6.onmicrosoft.com   JohannaL@4rhdc6.onmicrosoft.com
Joni Sherman      718bb614-ccf0-48f8-84a2-8df4f09efa14 JoniS@4rhdc6.onmicrosoft.com      JoniS@4rhdc6.onmicrosoft.com
Lee Gu            0b838a0a-f67c-448b-8731-ee3ddb18a605 LeeG@4rhdc6.onmicrosoft.com       LeeG@4rhdc6.onmicrosoft.com
Lidia Holloway    ab658cc5-fe15-4a7e-8a87-8dda42818a27 LidiaH@4rhdc6.onmicrosoft.com     LidiaH@4rhdc6.onmicrosoft.com
Lynne Robbins     578075eb-5400-4fe7-a225-cd8e0f3242f8 LynneR@4rhdc6.onmicrosoft.com     LynneR@4rhdc6.onmicrosoft.com
Megan Bowen       ef935576-05f9-46fd-bf19-995d14926ea1 MeganB@4rhdc6.onmicrosoft.com     MeganB@4rhdc6.onmicrosoft.com
Miriam Graham     fee33a0e-c6cf-4a34-9ed6-6e4c7bf62521 MiriamG@4rhdc6.onmicrosoft.com    MiriamG@4rhdc6.onmicrosoft.com
Nestor Wilke      c168db1f-588b-4746-aa22-44396fe83c30 NestorW@4rhdc6.onmicrosoft.com    NestorW@4rhdc6.onmicrosoft.com
Patti Fernandez   d15033b7-6556-4bcd-8ec5-0c3f7ff7e9be PattiF@4rhdc6.onmicrosoft.com     PattiF@4rhdc6.onmicrosoft.com
Phisher           0ce655b4-3623-4931-ad67-7592e8c6ce9c phisher@4rhdc6.onmicrosoft.com    phisher@4rhdc6.onmicrosoft.com
Pradeep Gupta     e65bc282-d8ea-4018-a5b3-3e3f03cdec35 PradeepG@4rhdc6.onmicrosoft.com   PradeepG@4rhdc6.onmicrosoft.com
ts.admin          e006cd69-6c71-4a26-9b68-2d72d0788c06                                   ts.admin@4rhdc6.onmicrosoft.com
```

```powershell
PS C:\Users\Peas\Documents\WindowsPowerShell> Get-AADIntTenantDetails


odata.type                                : Microsoft.DirectoryServices.TenantDetail
objectType                                : Company
objectId                                  : 05985beb-42bc-4c24-bf49-c1730a825406
deletionTimestamp                         :
assignedPlans                             : {@{assignedTimestamp=2025-10-12T14:35:08Z; capabilityStatus=Enabled; service=AzureAnalysis; servicePlanId=2049e525-b859-401b-b2a0-e0a31c4b1fe4},
                                            @{assignedTimestamp=2025-10-12T14:35:08Z; capabilityStatus=Enabled; service=Microsoft.ProjectBabylon;
                                            servicePlanId=c948ea65-2053-4a5a-8a62-9eaaaf11b522}, @{assignedTimestamp=2023-10-18T04:00:07Z; capabilityStatus=Enabled; service=CRM;
                                            servicePlanId=17ab22cd-a0b3-4536-910a-cb6eb12696c0}, @{assignedTimestamp=2023-10-18T04:00:07Z; capabilityStatus=Enabled; service=exchange;
                                            servicePlanId=113feb6c-3fe4-4440-bddc-54d774bf0318}...}
authorizedServiceInstance                 : {Microsoft.ProjectBabylon/NA001, AzureAnalysis/SDF, exchange/namprd04-012-01, ProcessSimple/NA001...}
city                                      : Ellicott City
cloudRtcUserPolicies                      :
companyLastDirSyncTime                    :
companyTags                               : {o365.microsoft.com/startdate=638304432108764015, azure.microsoft.com/developer365=active, o365.microsoft.com/version=15,
                                            o365.microsoft.com/signupexperience=GeminiSignUpUI}
compassEnabled                            :
country                                   :
countryLetterCode                         : US
dirSyncEnabled                            :
displayName                               : HuntressCTF
isMultipleDataLocationsForServicesEnabled :
marketingNotificationEmails               : {}
postalCode                                : 21043
preferredLanguage                         : en
privacyProfile                            : @{contactEmail=huntressctf@outlook.com; statementUrl=}
provisionedPlans                          : {@{capabilityStatus=Deleted; provisioningStatus=Success; service=RMSOnline}, @{capabilityStatus=Deleted; provisioningStatus=Success;
                                            service=RMSOnline}, @{capabilityStatus=Deleted; provisioningStatus=Success; service=RMSOnline}, @{capabilityStatus=Deleted;
                                            provisioningStatus=Success; service=SCO}...}
provisioningErrors                        : {}
releaseTrack                              :
replicationScope                          : NA
securityComplianceNotificationMails       : {}
securityComplianceNotificationPhones      : {}
selfServePasswordResetPolicy              :
state                                     : md
street                                    : 101 Huntress Way
technicalNotificationMails                : {nattyp@51tjxh.onmicrosoft.com}
telephoneNumber                           : 8005555555
tenantType                                :
createdDateTime                           : 2023-09-16T06:40:09Z
verifiedDomains                           : {@{capabilities=Email, OfficeCommunicationsOnline; default=True; id=000520000FC960F2; initial=True; name=4rhdc6.onmicrosoft.com; type=Managed}}
windowsCredentialsEncryptionCertificate   :
```

```powershell
PS C:\Users\Peas\Documents\WindowsPowerShell> Get-AADIntConditionalAccessPolicies


odata.type          : Microsoft.DirectoryServices.Policy
objectType          : Policy
objectId            : 781fecfa-78c7-41b3-9961-fd82132465e3
deletionTimestamp   :
displayName         : Default Policy
keyCredentials      : {}
policyType          : 18
policyDetail        : {{"Version":0,"State":"Disabled"}}
policyIdentifier    : 2025-09-22T23:49:04.4610884Z
tenantDefaultPolicy : 18
```


phisher@4rhdc6.onmicrosoft.com:PhishingAllTheTime19273!!

My sea is made of data, my shore a glowing screen, I cast my line with careful code, in a vast and global scene.
My lure is not a worm or fly, but a name you trust, a prize, My hook is hid within a link, disguised before your eyes.
I do not fish for flesh or fin, but for a private key, reeling in the secrets you mistakenly give to me.
Send to that which is found within the above, to the destination you have yet to reveal, and the secret you seek will reveal.


PS C:\Users\Peas> Get-MgDevice

DeletedDateTime Id                                   AccountEnabled ApproximateLastSignInDateTime ComplianceExpirationDateTime DeviceCate
                                                                                                                               gory
--------------- --                                   -------------- ----------------------------- ---------------------------- ----------
                bc95bf28-8573-4287-ae07-8874084bdb27 False          12/10/2025 3:55:01 PM
                eba9dd67-b44a-4822-9f4b-4f6374a3cba5 True           12/10/2025 4:31:12 PM
