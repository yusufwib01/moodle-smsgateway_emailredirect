# SMS Gateway Email Redirect

A Moodle SMS gateway plugin that redirects SMS messages to email, useful for testing SMS MFA without a real SMS provider.

## Requirements

- Moodle 5.0 or later

## Installation

1. Copy the `smsgateway_emailredirect` folder to your Moodle `public/sms/gateway/` directory
2. Visit your site's admin notifications page to complete the installation
3. The plugin will automatically register its hook callbacks

## Usage

After installation, administrators need to configure a gateway instance and point the SMS factor to it:

1. Go to **Site administration > Server > SMS gateways**
2. Add a new gateway and select **SMS gateway email redirect**
3. Set the **Email subject prefix** (default: `[SMS Test]`)
4. Save, then note the gateway instance ID
5. Go to **Site administration > Plugins > Multi-factor authentication > SMS**
6. Select the newly created gateway from the **SMS gateway** dropdown
7. Save changes

When an SMS MFA code is triggered, the OTP will be delivered to the recipient's Moodle email address instead of a real phone number.

## Author

Yusuf Wibisono <yusuf.wibisono@moodle.com>
