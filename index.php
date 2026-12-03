<?php

require_once "functions.php";

// Main Menu
while (true) {

    echo "\n================================\n";
    echo "       ADDRESS BOOK SYSTEM      \n";
    echo "================================\n";
    echo "1. Add Contact\n";
    echo "2. Search Contact\n";
    echo "3. Update Contact\n";
    echo "4. Delete Contact\n";
    echo "5. View All Contacts\n";
    echo "6. Exit\n";
    echo "================================\n";

    $choice = readline("Enter your choice: ");

    switch ($choice) {

        case 1:
            $name = readline("Enter Name: ");
            $phone = readline("Enter Phone: ");
            $email = readline("Enter Email: ");

            addContact($conn, $name, $phone, $email);
            break;

        case 2:
            $id = (int)readline("Enter Contact ID: ");

            searchContact($conn, $id);
            break;

        case 3:
            $id = (int)readline("Enter Contact ID: ");

            $name = readline("Enter New Name: ");
            $phone = readline("Enter New Phone: ");
            $email = readline("Enter New Email: ");

            updateContact($conn, $id, $name, $phone, $email);
            break;

        case 4:
            $id = (int)readline("Enter Contact ID: ");

            deleteContact($conn, $id);
            break;

        case 5:
            viewContacts($conn);
            break;

        case 6:
            echo "Thank You for Using Address Book!\n";

            $conn->close();
            exit;

        default:
            echo "Invalid Choice! Please Try Again.\n";
    }
}

?>