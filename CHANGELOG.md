# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-02

### Added
- `Api\Data\PhoneNumberInterface` (`@api`), valid by construction: a plus sign followed by 8 to 15 digits (E.164),
  with `getMasked()` showing only the first two and the last four digits (`+45 •••• 5678`).
- `Api\PhoneNumberParserInterface` (`@api`): drops spaces, hyphens, dots and brackets, reads a leading `00` as `+`,
  and refuses a number without its country code with `Exception\InvalidPhoneNumberException`.
- `Api\Data\SmsMessageInterface` and `Api\SmsMessageFactoryInterface` (`@api`): one text for one number.
- `Api\SmsSenderInterface` (`@api`): sends through the transport whose code `sms/general/transport` names for the
  store; an unknown code refuses the message with `Exception\SmsUnavailableException`.
- `Api\SmsTransportInterface` (`@api`), the extension point: a module adds its transport to the `transports`
  argument of `Model\TransportPool` in its global `etc/di.xml`; the transport is found by its `getCode()`.
- The `log` transport (the default): one line `SMS to <number>: <text>` in `var/log/sms.log`. It works only in
  developer mode; in default and production mode it writes nothing and refuses the message.
- Configuration *Stores > Configuration > General > Text Messages* (ACL `Hryvinskyi_Sms::config`).
