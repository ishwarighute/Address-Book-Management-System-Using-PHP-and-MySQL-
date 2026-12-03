<?php

require_once "db.php";

// 1. Add Contact
function addContact($conn, $name, $phone, $email)
{
    $sql = "INSERT INTO contacts (name, phone, email) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $phone, $email);

    if ($stmt->execute()) {
        echo "Contact Added Successfully!\n";
    } else {
        echo "Error: " . $stmt->error . "\n";
    }

    $stmt->close();
}


// 2. Search Contact
function searchContact($conn, $id)
{
    $sql = "SELECT * FROM contacts WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "\nContact Details:\n";
            echo "ID: " . $row['id'] . "\n";
            echo "Name: " . $row['name'] . "\n";
            echo "Phone: " . $row['phone'] . "\n";
            echo "Email: " . $row['email'] . "\n";
        }
    } else {
        echo "Contact Not Found!\n";
    }

    $stmt->close();
}


// 3. Update Contact
function updateContact($conn, $id, $name, $phone, $email)
{
    $sql = "UPDATE contacts SET name=?, phone=?, email=? WHERE id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $phone, $email, $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Contact Updated Successfully!\n";
        } else {
            echo "Contact Not Found or No Changes Made!\n";
        }
    } else {
        echo "Error: " . $stmt->error . "\n";
    }

    $stmt->close();
}


// 4. Delete Contact
function deleteContact($conn, $id)
{
    $sql = "DELETE FROM contacts WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Contact Deleted Successfully!\n";
        } else {
            echo "Contact Not Found!\n";
        }
    } else {
        echo "Error: " . $stmt->error . "\n";
    }

    $stmt->close();
}


// 5. View All Contacts
function viewContacts($conn)
{
    $sql = "SELECT * FROM contacts";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "\n===== ALL CONTACTS =====\n";

        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . "\n";
            echo "Name: " . $row['name'] . "\n";
            echo "Phone: " . $row['phone'] . "\n";
            echo "Email: " . $row['email'] . "\n";
            echo "----------------------\n";
        }
    } else {
        echo "No Contacts Available!\n";
    }
}

?>