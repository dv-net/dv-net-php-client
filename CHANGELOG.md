# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.9.10] - 2026-12-18

- Add refunds of blocked transactions: `estimateRefund`, `sendRefundCode`, `createRefund` and `getRefund`

## [0.9.9] - 2026-09-23

- Replace single-currency rate with bulk `GET /store/currencies/rate` (`getStoreCurrenciesRates`) and include `original_rate` alongside scale-adjusted `rate`

## [0.9.8] - 2026-08-31

- Make `paidAt` nullable in unconfirmed webhooks

## [0.9.7] - 2025-12-05

- Reading response body with rewinding

## [0.9.6] - 2025-12-01

- Provide routes for extended currencies info

## [0.9.5] - 2025-11-07

- Provide unconfirmed transactions route

## [0.9.4] - 2025-09-01

- Blockchain icons

## [0.9.3] - 2025-08-19

- Update Withdrawal webhook schema

## [0.9.2] - 2025-07-24

- Provide a new method, deleteWithdrawalFromProcessing
- Minor fixes

## [0.9.1] - 2025-07-07

- Add currency id to store/currencies route

## [0.9.0] - 2025-05-20

- Public release
