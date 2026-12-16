---
pdm_version: "0.1"
id: prime-kit-packagist-publication-plan
name: Packagist Publication Plan
slug: prime-kit-packagist-publication-plan
type: planning.plan
status: draft
created_at: 2026-12-16
updated_at: 2026-12-17
owners:
  - period-labs
relations:
  - type: depends_on
    target: prime-kit-php-release-plan
  - type: related_to
    target: prime-kit-backlog
---

# Packagist Publication Plan

**Publication record.** The Owner gave the publication GO on 2026-12-16 (Period-Inc/Codes#8, 23:00 JST), and `period/prime-kit` `v0.1.0` was [published on Packagist](https://packagist.org/packages/period/prime-kit) on 2026-12-16 at 15:42 UTC. The Executor and B each verified that source and dist reference `3045a7cbf242304134c7b019e66092c8fdf53ed6`, that the license is MIT, and that a clean install without a `repositories` entry works.

Still open on 2026-12-17:

- Automatic updates are not set up: Packagist says so, and the repository has no webhook.
- Only one maintainer is listed.
- Two-factor authentication and organization control of the account are not publicly visible, so the account owner must confirm them.

The readiness table and steps below describe the state before publication.

## Objective

Make `period/prime-kit` ready to submit to Packagist, so that a publication GO can be executed without open questions.

## Scope

Readiness checked on 2026-12-16:

| Item | Result |
|---|---|
| Package name | `period/prime-kit` is free: `repo.packagist.org/p2/period/prime-kit.json` returns 404 |
| Vendor | `period` has no packages, so it is unclaimed and unprotected. Anyone could claim it before Period does |
| Similar name | `prime-kit/boost-guidelines-skills` is an unrelated vendor. There is no package collision, but the names may be confused |
| Repository | Public, with `composer.json` at the root |
| Version | Tag `v0.1.0` at `3045a7cbf242304134c7b019e66092c8fdf53ed6`. `composer.json` has no `version` field, so Packagist reads the version from the tag |
| Metadata at the tag | `name`, `description`, `type`, `license` (MIT), `require` and `autoload` are present, and `composer validate --strict` passes |
| Optional metadata | `keywords`, `homepage`, `support` and `authors` are absent. They are not required, and adding them needs a later version |
| Installation | A clean project installs `0.1.0` from the VCS repository, and the lock file references the tagged commit |
| Webhook | The repository has none |

**Effect on WP-Kit (resolved by the publication):** Composer reads `repositories` only from the root project. Until `period/prime-kit` is on Packagist, every project that installs a WP-Kit version depending on it must add the Prime Kit VCS repository to its own `composer.json`, or dependency resolution fails.

Out of scope: a new version, changes to `v0.1.0`, and publication of WP-Kit.

## Steps

The Owner decisions come first. The publication steps run only after an explicit publication GO.

### Owner decisions before the GO

1. **Vendor name.** Confirm `period`. The package name cannot be changed after submission, and the first published package protects the vendor name.
2. **Account owner.** Choose the Packagist account that will own the package. An organization-controlled account with two-factor authentication and at least one additional maintainer is recommended, so that access does not depend on one person.
3. **Update method.** Choose one:
   - **(A) Recommended:** sign in to Packagist through GitHub and let it configure the hook. No API token is stored by hand, but Packagist needs access to the Period-Labs organization.
   - **(B)** Add a GitHub webhook manually: payload URL `https://packagist.org/api/github?username=<account>`, content type `application/json`, the push event only, and the Packagist API token as the secret. The token must never be committed, logged or pasted into an issue.
4. **Branches.** Packagist lists branches as `dev-*` versions. Decide whether to delete the merged working branches before submission. Deletion needs approval.

### After the publication GO

1. Repeat the name, vendor, tag and `composer validate --strict` checks.
2. The account owner submits `https://github.com/Period-Labs/Prime-Kit`.
3. Check that Packagist shows `v0.1.0` with source reference `3045a7cbf242304134c7b019e66092c8fdf53ed6` and the MIT license.
4. Install `period/prime-kit:0.1.0` in a clean project **without** a `repositories` entry, and compare the lock reference.
5. Configure the chosen update method and confirm that a delivery succeeds.
6. Add the second maintainer.
7. Update the installation instructions in the README and the GitHub Release. Consumers may then remove their VCS repository entry in a separately reviewed change.

### If something goes wrong

- Wrong metadata: fix it in a new patch version. Never move or replace `v0.1.0`.
- Name already taken at execution time: stop and return to the Owner.
- Token exposed: revoke it on Packagist first, then replace the webhook secret.

## Dependencies

- Tag and GitHub Release `v0.1.0`: complete.
- The Owner decisions above and an explicit publication GO.

## Completion

The plan is complete when Packagist serves `period/prime-kit` `0.1.0` at the tagged commit, a clean installation without a VCS entry is recorded, automatic updates work, and an Evaluator has verified the result.
