# Upgrade rules

1. Do not skip major version lines when upgrading.
2. Confirm the base version currently installed before you upgrade.
3. Download the matching upgrade package and extract/overwrite it onto the project root.
4. Validate the upgrade in a development / staging environment before production rollout.

## Disclaimer

Any loss caused by an upgrade is unrelated to SAPI++. Decide whether to upgrade at your own risk.

## Note

The `upgrade/` directory only stores upgrade packages. It is not required for SAPI++ runtime and can be removed after deployment if you do not need it.
