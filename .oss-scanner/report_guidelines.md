# How we would like reports written

What is in scope, who the attackers are and how severity is rated is in `threat_model.md`. This file is only about the shape of a report.

## Layout and length
- Title: the observed behaviour and where it happens, in one line, for example "A customer can read the address of another customer through the shop API". A vulnerability class alone ("IDOR", "XSS") is not a title.
- Sections in this order: Summary, Affected versions, Details, Proof of concept, Impact, Suggested fix. Summary, Details, Proof of concept and Impact are the fields of the GitHub advisory form the report is copied into.
- One root cause per report. If several routes or API operations share it, list them all in the same report.
- About one page, not counting the reproducer and the patch.

## What every report should state
- Summary: one sentence in the form "<attacker> can <action> against <target>, which they otherwise could not", with an attacker the threat model names.
- Affected versions: the commit of `2.2` that was tested, then the answer on `2.3` that the threat model asks for, with the comparison it rests on. `2.3` is not built in the image: say that this answer comes from reading the code. Label any wider range, such as earlier releases, as an inference.
- Details: the route or API operation, the file and method with the faulty or missing check, and the check that should have stopped the request.
- Next to the configuration the threat model asks for, one sentence on whether a store with the default configuration is affected.
- Impact: what the attacker gains, as data or as a concrete outcome for a cart, an order or a payment.
- The CVSS v3.1 vector, next to the severity rated on the scale of the threat model, with one line of reasoning for each metric that is not obvious.
- The CWE identifier.
- For a finding in a Sylius package of `vendor/sylius/`, the package and the installed version go in the title and in Affected versions.

## Proof of concept
- The reproducer is the PHPUnit test the threat model asks for. It fails before the patch and passes after it.
- Give the command that runs it and the relevant lines of its output, before and after the patch.
- When requests over HTTP show the issue more directly, `curl` commands against the served store may be added to the test, with the setup first and the attack last, and with the observed and the expected response. They do not replace the test.
- Leave tokens and session cookies out of the text: obtain them inside the commands.

## Style
- Plain Markdown and plain punctuation, no tables wider than three columns, no emoji.
- Say what was run and what was only read. Do not call a step confirmed unless it was executed in the image.
- Name files by their path from the root of the repository, and methods as `Class::method`.
