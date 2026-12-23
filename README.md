# lhc-pageloader

Page Loader for Live Helper Chat (https://livehelperchat.com/)

A lightweight and customizable extension that displays an animated overlay while the Live Helper Chat admin panel is loading. It enhances the user experience by hiding page content until the application is fully ready and interactive.

<img width="1126" height="614" alt="Screenshot 2026-12-23 221329" src="https://github.com/user-attachments/assets/a555a369-3c5e-480a-820d-cbeffa684e35" />


## Features
- 4 animation styles: spinner, three dots, progress bar, pulsing circle
- Customizable color via a native color picker
- Adjustable background opacity (10-95%)
- Auto-close timer (configurable from 5 to 600 seconds)
- Custom message displayed under the animation (max 100 characters)
- Multilingual support (automatically detects English/Italian)
- Zero external dependencies: all CSS and JS are inline
- Secure: built-in CSRF protection, strict input sanitization, and output escaping

## Requirements
- Live Helper Chat (any recent version)
- PHP 7.4 or higher
- Write permissions on the lhc_web/extension/ directory

## Installation

1. Download the extension
Download the latest version from the Releases section and extract the lhc-pageloader-X.Y.Z.zip file.
Alternatively, clone the repository directly into your extensions folder:
cd /path/to/lhc_web/extension/
git clone https://github.com/PeopleInside/lhc-pageloader.git

2. Copy the folder
Ensure that the pageloader folder is placed exactly here:
lhc_web/extension/pageloader/
Important: The folder to copy is pageloader, not the entire repository root.

3. Register the extension
Open the file lhc_web/settings/settings.ini.php and add pageloader to the extensions array, without removing any existing extensions:
'extensions' => array(
    0 => 'other_existing_extension',
    1 => 'pageloader',
),

4. Clear the cache
From the LHC admin panel, navigate to: System configuration -> Clear cache

5. Configure the extension
Open the following URL in your browser:
https://yourdomain.com/index.php/site_admin/pageloader/settings
Or navigate to System configuration and select the "Page loader" tab.

## Configuration Options
- Show loader: Enable or disable the overlay (true/false)
- Loader type: Animation style (spinner, dots, bar, pulse)
- Color: Main color of the animation (Any valid hex color, e.g., #2f80ed)
- Background opacity: Transparency of the overlay (10 - 95 %)
- Show "Close" after: Time before the close button appears (5 - 600 seconds)
- Message: Text displayed below the animation (Max 100 characters)

Tip: Use the "Preview" button to test your settings in real-time before saving.

## User Permissions
Non-administrator users who need to configure the loader require the following permission:
lhpageloader / configure
This can be assigned in: Users and groups -> Groups -> Roles/Permissions.

## Uninstallation
1. Open lhc_web/settings/settings.ini.php
2. Remove pageloader from the extensions array
3. Clear the LHC cache
4. (Optional) Delete the lhc_web/extension/pageloader/ directory

## Development Structure
pageloader/
|-- bootstrap/
|   |-- bootstrap.php           (Extension initialization)
|-- classes/
|   |-- pageloadersettings.php  (Configuration management)
|-- design/
|   |-- pageloadertheme/
|       |-- tpl/                (Templates and UI hooks)
|-- modules/
    |-- lhpageloader/
        |-- module.php          (Route definitions)
        |-- settings.php        (Settings endpoint)

## Disclaimer
This software is provided "AS IS", without any warranty. While it has been tested and reasonable efforts are made to ensure security and reliability, no guarantees are provided. As an open project, anyone may contribute or report issues, but this does not imply endorsement or liability from the maintainers.

You use this software entirely at your own risk. The authors and contributors are not liable for any damages, data loss, or unexpected behavior resulting from its use, modification, or distribution. Always review and test the code independently before deploying it in critical or production environments.

## License
This project is distributed under the GNU GPLv3 License.
Copyright (C) 2026 PeopleInside
This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

## Contributing
Bug reports, feature suggestions, and pull requests are welcome! Please open an issue or submit a PR.
