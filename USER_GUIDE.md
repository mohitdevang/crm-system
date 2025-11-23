# CRM System - User Guide

## Table of Contents
1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [Contacts Management](#contacts-management)
4. [Custom Fields Management](#custom-fields-management)
5. [Merging Contacts](#merging-contacts)
6. [Search and Filter](#search-and-filter)

---

## Introduction

This CRM (Customer Relationship Management) system allows you to manage contacts with standard and custom fields. You can create, edit, delete, and merge contacts efficiently using an intuitive web interface.

### Key Features
- **Contact Management**: Full CRUD operations for contacts
- **Custom Fields**: Create and manage additional fields for contacts
- **Contact Merging**: Merge duplicate contacts while preserving all data
- **Advanced Search**: Filter contacts by name, email, and gender
- **AJAX Operations**: Fast, seamless operations without page reloads

---

## Getting Started

### Accessing the Application

1. **Open your web browser** and navigate to the application URL:
   ```
   http://localhost/crm-project/public
   ```
   Or if using Laravel's built-in server:
   ```
   http://localhost:8000
   ```

2. **Home Page**: The application will automatically redirect you to the Contacts page.

3. **Navigation Menu**: Use the top navigation bar to access:
   - **Contacts**: View and manage all contacts
   - **Custom Fields**: Manage custom field definitions

---

## Contacts Management

### Viewing Contacts

1. Click on **"Contacts"** in the navigation menu or visit the home page.
2. You'll see a list of all active (non-merged) contacts in a table format.
3. Each contact displays:
   - Profile image (if uploaded)
   - Name
   - Email
   - Phone number
   - Gender
   - Custom fields (as badges)
   - Action buttons

### Creating a New Contact

1. Click the **"Add New Contact"** button at the top right of the Contacts page.
2. Fill in the form fields:
   - **Name** (Required): Enter the contact's full name
   - **Email** (Required): Enter a unique email address
   - **Phone**: Enter phone number (optional)
   - **Gender**: Select from Male, Female, or Other (optional)
   - **Profile Image**: Upload an image file (max 2MB, formats: jpeg, png, jpg, gif)
   - **Additional File**: Upload any document (max 5MB)
   - **Custom Fields**: Fill in any custom fields that have been created
3. Click **"Create Contact"**.
4. A success message will appear, and you'll be redirected to the contacts list.

**Note**: All operations use AJAX, so you won't see a full page reload. Success/error messages appear at the top of the page.

### Editing a Contact

1. From the contacts list, click the **blue eye icon** (View) or **yellow pencil icon** (Edit) next to the contact.
2. If viewing, click the **"Edit"** button in the top right.
3. Modify any fields you want to change.
4. Click **"Update Contact"**.
5. A success message will confirm the update.

### Viewing Contact Details

1. Click the **blue eye icon** (View) next to any contact.
2. You'll see a detailed view showing:
   - Profile image
   - All standard fields
   - All custom fields
   - File attachments
   - Creation and update timestamps
   - Merge history (if applicable)

### Deleting a Contact

1. From the contacts list, click the **red trash icon** next to the contact.
2. Confirm the deletion in the popup dialog.
3. The contact will be deleted immediately via AJAX, and the list will refresh.

**Warning**: This action cannot be undone. All associated files and custom field data will be permanently deleted.

---

## Custom Fields Management

### What are Custom Fields?

Custom fields allow you to add additional information to contacts beyond the standard fields (name, email, phone, gender). Examples include:
- Birthday
- Company Name
- Address
- Website
- Notes
- Any other information you need

### Viewing Custom Fields

1. Click **"Custom Fields"** in the navigation menu.
2. You'll see a list of all defined custom fields with:
   - Field Name (internal identifier)
   - Field Label (display name)
   - Field Type (text, email, number, date, textarea)
   - Required status
   - Creation date
   - Action buttons

### Creating a Custom Field

1. Click **"Add New Custom Field"** button.
2. Fill in the form:
   - **Field Name** (Required): Internal identifier (lowercase, no spaces)
     - Example: `birthday`, `company_name`, `website`
   - **Field Label** (Required): Display name shown to users
     - Example: "Birthday", "Company Name", "Website"
   - **Field Type** (Required): Select from:
     - **Text**: Single-line text input
     - **Email**: Email format validation
     - **Number**: Numeric input
     - **Date**: Date picker
     - **Textarea**: Multi-line text input
   - **Required Field**: Check if this field must be filled when creating/editing contacts
3. Click **"Create Custom Field"**.
4. The new field will immediately be available when creating or editing contacts.

### Editing a Custom Field

1. From the custom fields list, click the **yellow pencil icon** next to the field.
2. Modify the field properties.
3. Click **"Update Custom Field"**.

**Note**: Changing a field type may affect existing data. Use caution when modifying existing fields.

### Deleting a Custom Field

1. From the custom fields list, click the **red trash icon** next to the field.
2. Confirm the deletion.
3. **Warning**: This will also delete all values for this field from all contacts.

---

## Merging Contacts

### When to Merge Contacts

Merge contacts when you have duplicate entries for the same person or organization. The merge feature combines data from two contacts while preserving all information.

### How to Merge Contacts

1. **Initiate Merge**:
   - From the contacts list, click the **blue merge icon** (↔) next to the contact you want to merge (this will be the "secondary" contact).

2. **Select Master Contact**:
   - A modal popup will appear.
   - Select the **"Master Contact"** from the dropdown (this contact will be retained).
   - The master contact is the one that will remain after the merge.

3. **Review Merge Preview**:
   - After selecting the master contact, a preview will show:
     - **Master Contact** (left side): The contact that will be retained
     - **Secondary Contact** (right side): The contact that will be merged
   - Review the data from both contacts.

4. **Confirm Merge**:
   - Click **"Confirm Merge"** button.
   - Confirm the action in the popup dialog.
   - The merge will execute, and you'll see a success message.

### Merge Policy

The system follows these rules when merging:

1. **Master Contact Data**: All master contact data is retained as-is.
2. **Additional Emails/Phones**: If the secondary contact has different email or phone, they are stored as additional information.
3. **Custom Fields**:
   - If the secondary contact has a custom field that the master doesn't have, it will be added to the master.
   - If both contacts have the same custom field with different values, the master's value is kept.
   - The secondary contact's value is tracked in the merge history.
4. **Secondary Contact**: The secondary contact is marked as "merged" (not deleted) and linked to the master contact. This preserves data integrity and allows tracking.

### Viewing Merge History

- When viewing a contact that has been merged with others, you'll see information about merged contacts in the details page.

---

## Search and Filter

### Using Filters

The Contacts page includes a filter section at the top:

1. **Filter by Name**:
   - Enter part of a name in the "Name" field.
   - Results update automatically as you type (via AJAX).

2. **Filter by Email**:
   - Enter part of an email address.
   - Results update automatically.

3. **Filter by Gender**:
   - Select a gender from the dropdown (Male, Female, Other, or All).
   - Results update immediately.

4. **Combining Filters**:
   - You can use multiple filters at once.
   - For example: Search for "John" in name AND "male" in gender.

5. **Clear Filters**:
   - Click the **"Clear"** button to reset all filters.
   - Or click **"Search"** to apply current filter values.

### Real-time Updates

- Filter results update automatically without page reload (AJAX).
- The contact list refreshes instantly as you change filter values.
- No need to click a "Search" button for individual filters.

---

## Tips and Best Practices

1. **Email Uniqueness**: Each contact must have a unique email address. The system will prevent duplicates.

2. **File Uploads**:
   - Profile images: Keep under 2MB for faster loading.
   - Additional files: Keep under 5MB.
   - Supported image formats: JPEG, PNG, JPG, GIF.

3. **Custom Fields**:
   - Plan your custom fields before creating many contacts.
   - Use descriptive field names and labels.
   - Mark important fields as "required" to ensure data completeness.

4. **Merging**:
   - Always review the merge preview before confirming.
   - Choose the contact with the most complete information as the master.
   - Merged contacts are not deleted, so you can track merge history.

5. **Data Integrity**:
   - The system preserves all data during merges.
   - No information is permanently lost.
   - Secondary contacts are marked as merged, not deleted.

---

## Troubleshooting

### Common Issues

1. **"Email already exists" error**:
   - Each contact must have a unique email.
   - Check if the contact already exists in the system.
   - Consider merging duplicate contacts instead of creating new ones.

2. **File upload fails**:
   - Check file size (profile image: 2MB max, additional file: 5MB max).
   - Ensure file format is supported.
   - Check your internet connection.

3. **Custom field not showing**:
   - Ensure the custom field is created in the Custom Fields section.
   - Refresh the page if you just created a new custom field.

4. **Filter not working**:
   - Clear all filters and try again.
   - Check your browser's JavaScript is enabled.
   - Try refreshing the page.

### Getting Help

If you encounter issues not covered in this guide:
1. Check that all required fields are filled.
2. Verify file sizes and formats.
3. Ensure JavaScript is enabled in your browser.
4. Contact your system administrator.

---

## Conclusion

This CRM system provides a comprehensive solution for managing contacts with flexible custom fields and powerful merge capabilities. All operations are fast and seamless thanks to AJAX integration, providing a modern user experience.

For technical details and setup instructions, please refer to the **Developer Guide**.

