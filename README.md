# UNIHUB

A website for managing vendor lots at events. Vendors book a lot, organizers manage the event, and people can apply to work as staff. We built it as a group project for CSC264.

## Features

Vendors can:

- Sign up, log in and reset their password
- Book a lot and fill in their shop details
- Go through a sample payment form
- Send questions to the organizer

Organizers can:

- Add and remove lots, and cancel bookings
- Approve or reject staff applications
- Reply to vendor questions

## Built with

PHP, MySQL, HTML, CSS, JavaScript, jQuery and Vue 3.

## Run it

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Copy the `Group Project Hosting` folder into `htdocs`.
3. Create the database and set its name and login in `conn.php`.
4. Open `Homepage.html` through `http://localhost`.

The database file isn't in this repo. You need to create the `vendor`, `organizer`, `booking`, `staff` and `inquiries` tables yourself, using the column names in the PHP files.

This is coursework, so don't use real card or bank details in the forms.

## Team

| Name | Role |
|---|---|
| Muhammad Qayyim bin Abd Razak | Project manager |
| Syazwan Zulhilme bin Zamri | Front-end developer |
| Danish Hazim bin Mohd Zahirulfaiza | Back-end developer |
| Muhammad Imran Aufa bin Abdul Rashid | DevOps engineer |
