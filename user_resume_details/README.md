# User Resume Details Module

## Overview

This module provides a custom form for users to submit their personal details and upload a resume. The submitted data is stored in a custom database table, and the uploaded resume is saved to the public files directory.

## Features

- A form to collect user's full name, email, phone number, experience, and skills.
- A file upload field for resumes (allowed extensions: pdf, doc, docx).
- Submissions are saved to a custom database table named `user_resume_data`.
- A "Thank You" page to confirm successful submission.

## Installation and Configuration

Follow these steps to install and configure the module:

### 1. Enable the Module

You can enable the module in one of the following ways:

- **Using Drush:**
  Open your terminal, navigate to your Drupal root directory, and run the following command:
  ```bash
  drush en user_resume_details
  ```

- **Using the Drupal UI:**
  1. Log in to your Drupal admin dashboard.
  2. Navigate to **Extend**.
  3. Find the **User Resume Details** module in the modules list.
  4. Check the box next to it and click **Install**.

### 2. Run Database Updates

After enabling the module, you need to run the database updates to create the `user_resume_data` table.

- **Using Drush:**
  Run the following command in your terminal:
  ```bash
  drush updb -y
  ```

- **Using the Drupal UI:**
  1. Navigate to ` /update.php` in your browser.
  2. Follow the on-screen instructions to apply the pending database updates.

### 3. Add a Menu Link

To make the resume submission form easily accessible, you can add a menu link to it.

1. Navigate to **Structure > Menus**.
2. Choose the menu where you want to add the link (e.g., **Main navigation**) and click **Add link**.
3. In the **Link title** field, enter a descriptive title, such as "Submit Resume".
4. In the **Link** field, enter `/resume/apply`.
5. Click **Save**.

## Usage

Once the module is enabled and the menu link is added, users can navigate to `/resume/apply` to access the form and submit their details. After a successful submission, they will be redirected to a "Thank You" page.

You can view the submitted data in the `user_resume_data` table in your Drupal database.
