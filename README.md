# BillTrust SSO Module

## Overview
The BillTrust SSO module provides Single Sign-On (SSO) integration with BillTrust payment and invoicing services, enabling seamless authentication and data synchronization between Magento 2 and BillTrust systems.

## Features
- Single Sign-On integration with BillTrust
- Secure authentication protocols
- Customer data synchronization
- Invoice management integration
- Payment processing integration
- API communication with BillTrust

## Installation
1. Copy the module files to your Magento installation
2. Run `php bin/magento module:enable BillTrustSso`
3. Run `php bin/magento setup:upgrade`
4. Run `php bin/magento setup:di:compile`
5. Run `php bin/magento setup:static-content:deploy`

## Configuration
Navigate to **Admin Panel > Stores > Configuration > BillTrust > SSO** to configure module settings.

## Setup Requirements
- BillTrust account credentials
- API access keys
- SSL certificate for secure communication
- Proper firewall configuration

## Usage
1. Configure BillTrust credentials in admin panel
2. Set up SSO endpoints and redirect URLs
3. Configure customer data mapping
4. Test the integration with BillTrust sandbox
5. Enable production mode when ready

## Features
- Secure SSO authentication with BillTrust
- Automatic customer account linking
- Invoice data synchronization
- Payment method integration
- Customer portal access
- Audit logging for all transactions

## Security
- OAuth 2.0 authentication
- Encrypted data transmission
- Secure session management
- Audit trail for all SSO activities

## Support
For support and questions, please contact the development team.

## Version
Current version: 1.0.0

## Compatibility
- Magento 2.4.x
- PHP 8.1+ 