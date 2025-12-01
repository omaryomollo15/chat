<script>
    console.log('data.blade.php loaded successfully');

    // --- Data for Chatbot Responses ---
    const botResponses = {
        "utter_greet": "Welcome! I'm Sophy. I know everything about this system, let me know what I can help you today?",
        "utter_ask_bot_identity": "I'm Sophy, am here to provide you the guideline on system usages. I've been trained to provide assistance wherever requested to. Kindly let me know what can I assist you",
"utter_marking_process": `HOW TO PERFORM EXAMINATION MARKING:\n
In order to do examination marking, the user must be assigned the TEACHER role in the system.\n
1. **Direct Portal Marking:** Teachers can log into the portal, select their assigned class and subject, and enter marks for each student directly into the online form. The system will automatically save and validate the entries.\n
2. **Excel Download & Upload:** Teachers may also choose to download the marksheet in Excel format from the portal. After filling in student marks offline, they can re-upload the completed sheet back into the system. The system will process the uploaded file and update student records accordingly.\n
⚠️ Note: A teacher can only mark subjects that have been assigned to them by the respective authority.`,
       "utter_fallback": "Sorry! I'm still on training, I don't trained yet on that matter i'll be comfortable to share anything based on my trained data. Kindly contact my administrator for more information",

       "utter_record_transactions": `HOW TO RECORD TRANSACTIONS:\n
Parents and guardians have several options for making and recording payments in the system:\n
1. **Online Payment with Receipt Upload:** Parents can log into the portal, make a payment, and upload the receipt directly into the system. Once submitted, the payment record will be created and will remain pending until confirmed by the school administrator.\n
2. **Receipt Submission at School:** Parents may choose to pay externally (e.g., bank deposit or mobile money) and then either:\n   - Upload the receipt into the portal, OR\n   - Deliver the physical receipt to the school secretary for manual recording in the system.\n
3. **Cash Payment at School:** Parents can also make direct cash payments at the school office. The school secretary or cashier will record the transaction into the system on behalf of the parent.\n
💡 **Types of Payments:** Transactions can include, but are not limited to:\n
- School Fees\n
- Hostel/Accommodation Fees\n
- Transport Fees\n
- Examination Fees\n
- Other approved charges\n
👩‍💼 **Management of Records:** The **Accountant** and **Secretary** have the rights to review, confirm, and manage all transaction records in the system, unless their permissions are revoked by the system administrator.\n
⚠️ Note: Always ensure receipts are uploaded or submitted to avoid delays in confirmation.`,

"utter_report_and_messaging": `REPORT AND MESSAGING:\n
The Report and Messaging module is designed to simplify communication between the school and parents/guardians by using SMS notifications. This feature ensures that important information about students is shared quickly and securely with the right recipients.\n
🔑 **Who Can Send Messages:**\n
The following user roles have permission to access and use this feature:\n
- **Secretary:** Can send general notifications, payment reminders, and examination reports on behalf of the school.\n
- **Accountant:** Can send payment-related messages such as reminders, confirmations, or notices about outstanding balances.\n
- **Admin:** Has full rights to send any type of message (report, reminder, custom) to any student or parent.\n
- **Academic Staff:** Can send examination-related reports and academic updates directly to parents.\n
💬 **What Types of Messages Can Be Sent:**\n
Authorized users can send messages regarding anything related to the student, including:\n
- Examination results (mid-term, end-term, or special exams)\n
- Payment reminders (fees, hostel, transport, or any other charges)\n
- Notifications about school events (meetings, sports day, graduation, trips)\n
- Announcements of public or private issues concerning specific students or the entire school community\n
- Custom messages that address any matter requiring direct communication\n
📌 **How to Send a Message:**\n
1. From the left-hand main menu, select **Report & Message**.\n
2. Click on the **Recipient** button to choose the students/guardians you want to send the message to.\n
3. Fill out the recipient form by selecting the appropriate class, subject, or student list depending on your need.\n
4. After submitting the form, the system will generate the list of eligible recipients.\n
5. Select the message type (Report, Payment Reminder, Custom, or Template) from the tabs.\n
6. Compose or select your message content.\n
7. Review the message and recipient list carefully.\n
8. Finally, click **Send** to deliver the SMS notifications to the selected recipients.\n
📑 **Messaging Tabs Explained:**\n
- **Template:** Allows users to create reusable messages that can be saved and used later. This is useful for frequently sent notifications, such as general announcements or reminders.\n
- **Payment Reminder:** Specifically designed for financial communication. It can automatically include payment details such as due amounts, deadlines, and outstanding balances.\n
- **Send Report:** This feature is used to send examination results directly to parents/guardians. Marks, grades, or comments can be included, depending on the system setup.\n
- **Send Custom Message:** Provides flexibility to write and send any custom message to the selected recipients. This is useful for one-off or unique communication.\n
⚙️ **Important Notes:**\n
- All messages will be delivered only to the students/guardians you have selected in the recipient form.\n
- Make sure that guardian contact information (such as phone numbers) is correctly filled in the student’s profile. If guardian details are missing or incomplete, the student will not appear in the messaging dashboard and will not receive any messages.\n
- Messages are logged in the system for accountability and tracking, allowing administrators to view the history of sent communications.\n
- Ensure proper permission management: if a role’s permission is revoked, they will no longer be able to access this module or send SMS messages.\n
✅ **Benefits of This Feature:**\n
- Ensures timely communication between the school and parents.\n
- Reduces paperwork by eliminating the need for manual notices.\n
- Allows for both bulk messaging (e.g., to a whole class) and targeted messaging (to a single student).\n
- Improves transparency and accountability in school communication.`,

"utter_access_and_manage_exams": `ACCESS AND MANAGE EXAMINATIONS:\n
The system provides different permissions for managing examinations depending on the user’s role.\n\n
🎓 **Academic Role:**\n
- Can create and manage exam categories from the **Tests & Examination** menu. Examples of categories include: Weekly Tests, Monthly Tests, Mid-Term Exams, and Final Exams.\n
- Once a category is created, the Academic can use it to create new examinations and assign them to specific period of time in a defined startup date & end date.\n
- Has the ability to publish examinations for students and teachers to access.\n
- Can update the examination status at any time:\n
  - **Pending:** Exam is created but not yet started.\n
  - **On-Going:** Exam is currently being administered or marked.\n
  - **Completed:** Exam is finalized, and results are available.\n
- Only examinations marked as **Completed** will make results accessible to permitted users.\n\n
👩‍🏫 **Teacher Role:**\n
- Teachers are allowed to mark examinations once the Academic role has updated the exam status to **On-Going**.\n
- Teachers can only mark subjects that are assigned to them by the school administrator.\n
- Marks entered by teachers are automatically linked to the student’s record in the system.\n\n
👥 **Other Roles (Parents, Secretary, Accountant, Admin, etc.):**\n
- Examination results can only be viewed when the exam status is set to **Completed**.\n
- Access to view results depends on permission:\n
  - **Parents/Guardians:** Can only view results for their children or of all depending on the permission setled.\n
  - **Secretary & Accountant:** Can view examination results for reporting or record-keeping purposes if granted access.\n
  - **Admin:** Has full rights to view all examinations and results.\n\n
⚠️ **Important Notes:**\n
- Results remain hidden until the exam is marked as **Completed** by the Academic role.\n
- Teachers cannot mark or modify results for exams that are still **Pending** or already **Completed**.\n
- Academic staff maintain full control over the exam lifecycle (creation → publishing → status updates → completion).\n
- All actions performed in this module are logged for accountability and transparency.\n\n
✅ **Benefits:**\n
- Streamlines the management of different types of exams.\n
- Ensures that only authorized roles can create, mark, and publish results.\n
- Improves transparency by controlling when results become visible.\n
- Reduces errors and enforces accountability in examination management.`


    };

    const markingProcessKeywords = ["marking", "process", "exam marking", "results"];
    const recordTransaction = ["transaction", "malipo", "fee",'ada','payment', "How to record transactions"];
    const reportAndMessaging = ['report','message','SMS','notification','taarifa'];
    const examinationAccessAndManagement = ['result','exam','exams','matokeo','faulu','fail'];

    const phonePricingData = {
        "oppo a18 4/64gb": {
            "brand": "oppo",
            "lock_solution": "O-Guard",
            "bei": 300000,
            "kianzio": 90000,
            "siku": 1700,
            "wiki": 11900,
            "mwezi": 51000
        },
        "oppo a18 4/128gb": {
            "brand": "oppo",
            "lock_solution": "O-Guard",
            "bei": 350000,
            "kianzio": 108000,
            "siku": 2000,
            "wiki": 14000,
            "mwezi": 60000
        },

    };

    // Updated Keyword Arrays from NLU Data
    const greetings = [
        "hi",
        "hello",
        "mambo",
        "Mambo",
        "mambo vipi",
        "habari",
        "Habari yako",
        "habari za asubuhi",
        "jambo",
        "Jambo vipi",
        "salaam",
        "vipi",
        "Vipi sasa",
        "za asubuhi",
        "za mchana",
        "za jioni",
        "za usiku",
        "habari za mchana",
        "habari za jioni",
        "sasa",
        "poa",
        "shikamoo",
        "niaje",
        "salama",
        "heko",
        "safi",
        "kipekee",
        "karibu"
    ];

    const thankYouKeywords = [
        "penda",
        "nimesaidika",
        "saidia",
        "nimemaliza",
        "saidika",
        "saidiwa",
        "fanikiwa",
        "nimefurahi",
        "furahi",
        "Asante",
        "Shukrani",
        "Asante sana",
        "Nashukuru",
        "Shukuru",
        "Asante kweli",
        "Shukrani za dhati",
        "Asante mno",
        "Nashukuru sana",
        "Shukrani nyingi",
        "Asante tena",
        "Shukuru kweli",
        "Asante rafiki",
        "Nashukuru mno",
        "Shukrani za moyo"
    ];


    const botIdentityKeywords = [
        "unafanya kazi gani?",
        "nani?",
        "Wewe ni nani?",
        "Wewe ni chatbot gani?",
        "Je, wewe ni nani hasa?",
        "Ni nani huyu ninayezungumza naye?",
        "Wewe ni programu gani?",
        "Je, una jina gani?",
        "Ni chatbot gani hii?",
        "Wewe ni bot ya aina gani?",
        "Je, wewe ni robot?",
        "Ni nani anayejibu maswali yangu?",
        "Wewe ni nani OnfonMobile?",
        "Je, wewe ni mtu au bot?",
        "Ni nani huyu anayezungumza nami?",
        "Wewe ni programu ya kusaidia vipi?",
        "Je, unawezaje kunisaidia?",
        "Ni bot gani hii ya OnfonMobile?",
        "Wewe ni nani kwenye mfumo huu?",
        "Je, wewe ni AI au mtu?",
        "Ni nani anayesimamia hii chatbot?",
        "Wewe ni bot ya kufanya nini?",
        "Je, wewe ni msaidizi wa kidigitali?",
        "Ni nani aliyekutengeneza?",
        "Wewe ni bot ya kusudi gani?",
        "Je, wewe ni msaidizi wa mauzo?",
        "Ni nani huyu anayejibu hapa?"
    ];


    // Export for potential module usage
    window.botResponses = botResponses;
    window.greetings = greetings;
    window.thankYouKeywords = thankYouKeywords;
    window.maintenanceKeywords = maintenanceKeywords;
    window.botIdentityKeywords = botIdentityKeywords;
    window.markingProcessKeywords = markingProcessKeywords;
</script>
