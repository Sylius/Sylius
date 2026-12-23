# How we would like patches made

The coding rules of the project are in `AGENTS.md`, at the root of the repository, and the place of a reproducer is in `threat_model.md`. This file adds what is specific to a security fix.

## Size and scope of a fix
- As narrow as possible: change the lines that cause the vulnerability and keep the surrounding structure. No refactoring, no renaming, no reformatting of untouched code.
- Fix every entry point that shares the root cause, in the same patch.
- A security fix ships in a patch release, so it goes further than the BC layer of `AGENTS.md`: leave public and protected method signatures, constructor arguments of services, interfaces, service ids, route names, serialization groups and exception types as they are, and add no deprecation. When a new constructor argument cannot be avoided, add it as the last one, make it nullable and keep the old behaviour when it is not passed.
- Prefer the mechanism the neighbouring code already uses: a `security` expression or a voter for an API operation, a Doctrine query extension for collections and items, a validator constraint for command input, a state machine guard for transitions.
- If a complete fix needs a behaviour change that users will notice, say so next to the patch and describe the change in one or two sentences.

## Code style
- No explanatory comments in production code and no changes to existing docblocks.
- The formatter is ECS: `vendor/bin/ecs check <file>` on the touched files.
- Service definitions on this branch are XML files under `Resources/config/services/` (on `2.3` they are PHP files). API resources are XML files under `Resources/config/api_platform/resources/`. Edit those, not generated or cached files.

## Tests
- The reproducer of the report becomes the regression test of the patch, in the place the threat model gives for it.
- Follow the neighbouring tests for the base class, the fixtures and the expected responses.
- Say which existing tests were run after the patch, and their result.

## Branch and commit message
- Write each patch the threat model asks for (against `2.2`, and against `2.3` when the code differs there) as a unified diff with paths from the root of the repository.
- For a Sylius package of `vendor/sylius/`, write the diff with paths from the root of that package, so that it applies in its repository.
- Commit subject: the area in brackets, then what changed, as the history of the branch does, for example `[API] Restrict address item access to its owner`. Subject line only, no body.
