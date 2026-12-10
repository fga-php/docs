---
title: "AuthZEN"
description: "Understand the AuthZEN Authorization API and how it maps to the FGA PHP contracts."
navigation:
  group: "Engines & Protocols"
  priority: 110
  label: "AuthZEN"
---
# AuthZEN

**Status:** Adapter wanted. There is no `fga-php/authzen` package yet.

AuthZEN is an OpenID Foundation standard for the API between a **Policy Enforcement Point (PEP)** and a **Policy Decision Point (PDP)**. It is not an authorization model and not an engine. It standardizes the question and the answer, not how the decision is made.

The [Authorization API 1.0](https://openid.github.io/authzen/) defines:

- Single access evaluation
- Batch access evaluations
- Subject, resource, and action search
- PDP metadata and capabilities

## The information model

A request has four parts:

| Part | Shape | Example |
| --- | --- | --- |
| Subject | `type`, `id`, optional properties | `{"type": "user", "id": "alice"}` |
| Action | `name`, optional properties | `{"name": "can_read"}` |
| Resource | `type`, `id`, optional properties | `{"type": "document", "id": "123"}` |
| Context | optional environment attributes | `{"time": "..."}` |

A response has a decision and optional context:

```json
{
  "decision": true,
  "context": {
    "reason": "owner"
  }
}
```

## Why it maps cleanly

The core package was designed around the same nouns:

| FGA PHP | AuthZEN |
| --- | --- |
| `Fga\Subject\Subject` | Subject |
| `Fga\Action\Action` | Action |
| `Fga\Resource\Resource` | Resource |
| `Fga\Evaluation\Evaluation` | One evaluation |
| `Fga\Evaluation\Decision` | Decision + context |
| `Fga\Evaluation\EvaluationsSemantic` | `execute_all`, `deny_on_first_deny`, `permit_on_first_permit` |
| `Fga\SubjectSearcher` | Subject search |
| `Fga\ResourceSearcher` | Resource search |
| `Fga\ActionSearcher` | Action search |
| `Fga\Page\PageRequest` / `PageInfo` | Opaque page tokens |
| `Fga\Options\RequestOptions::$extensions` | Vendor-specific PDP options |

This is not a coincidence: both models describe a subject, an action, a resource, optional context, and a decision.

## What an adapter would look like

```php
final readonly class AuthZenClient implements
    Fga\Evaluator,
    Fga\ResourceSearcher,
    Fga\SubjectSearcher,
    Fga\ActionSearcher
{
    public function __construct(
        private AuthZenTransport $http,
    ) {}

    public function evaluate(Fga\Evaluation\EvaluationRequest $request): Fga\Evaluation\Decision
    {
        $response = $this->http->post('/access/v1/evaluation', [
            'subject' => [
                'type' => $request->evaluation->subject->type,
                'id' => $request->evaluation->subject->id,
                'properties' => $request->evaluation->subject->properties,
            ],
            'action' => [
                'name' => $request->evaluation->action->name,
                'properties' => $request->evaluation->action->properties,
            ],
            'resource' => [
                'type' => $request->evaluation->resource->type,
                'id' => $request->evaluation->resource->id,
                'properties' => $request->evaluation->resource->properties,
            ],
            'context' => $request->evaluation->context,
        ]);

        return new Fga\Evaluation\Decision(
            (bool) $response['decision'],
            $response['context'] ?? [],
        );
    }

    // evaluateAll(), searchSubjects(), searchResources(), searchActions()...
}
```

The adapter would translate:

- `EvaluationRequest` → `/access/v1/evaluation`
- A batch + semantic → `/access/v1/evaluations`
- Search contracts → `/access/v1/search/subjects`, `/resources`, `/actions`
- Page cursors ↔ opaque `next_token`
- PDP errors → `Fga\Exception\FgaException` subclasses

## What AuthZEN does not define

- The policy language
- Where relationships or attributes are stored
- How a PDP reaches a decision
- How tuples are written
- A tuple store or model format

A client package is therefore an adapter to **a specific PDP**, not to "AuthZEN" in the abstract. Configuration needs the PDP endpoint and whatever authentication and policy identifiers that PDP requires.

## When AuthZEN is a good fit

- You already run a PDP from a vendor or platform team.
- Multiple applications need a vendor-neutral decision API.
- You want search endpoints with standardized pagination.
- You want to keep the decision boundary stable while changing the policy engine.

> **Context is not the same as contextual tuples**
>
> AuthZEN `context` carries request environment or attributes. FGA PHP has both evaluation context (`Evaluation::$context`) and contextual tuples (`RequestOptions::$contextualTuples`). A PDP may map them differently; document the mapping explicitly.

## Canonical reading

- [AuthZEN Authorization API 1.0](https://openid.github.io/authzen/)
- [OpenID AuthZEN Working Group](https://openid.net/wg/authzen/)
- [OpenID AuthZEN specifications](https://openid.net/wg/authzen/specifications/)
