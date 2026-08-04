---
name: create-skill
user-invocable: true
summary: Create a reusable VS Code Copilot skill file for agent customization workflows.
description: "Use when you need to define or update a SKILL.md for a workspace-level Copilot skill, including workflow steps, decision criteria, and output expectations."
---

# Create Skill

This skill helps you generate a workspace-scoped `SKILL.md` for VS Code Copilot agent customization, especially when you want to capture a repeatable workflow, decision logic, and quality checks.

## When to Use

- You need a new Copilot skill for a project-specific workflow.
- You want to formalize a multi-step process into a reusable instruction.
- You need a skill that guides tool selection, file creation, or agent customization.

## What This Skill Produces

- A valid `SKILL.md` file placed under `.github/skills/<name>/SKILL.md`.
- A clear description, `name`, and `user-invocable` metadata.
- An outline of:
    - workflow steps
    - decision points
    - completion criteria
    - next-best actions

## Creation Steps

1. Identify the desired outcome and scope (workspace-level vs personal).
2. Determine whether the task is best expressed as a skill, prompt, instruction, or custom agent.
3. Draft the YAML frontmatter and body content.
4. Save the file under the proper `.github/skills/` folder.
5. Validate that the skill includes a meaningful `description` and that the filename matches the skill name.

## Example Prompts

- "Create a Copilot skill for generating API route scaffolding in this Laravel project."
- "Create a SKILL.md for PHP unit test writing workflows."
- "Generate a reusable skill that checks for missing environment variables and updates `.env.example`."

## Notes

- Use workspace-scoped skills for team-shared workflows.
- Keep descriptions specific so Copilot can match the skill to the user's request.
- Prefer `SKILL.md` for multi-step workflows and reusable guidance.
