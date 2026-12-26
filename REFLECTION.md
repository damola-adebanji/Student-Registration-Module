# Reflection

## 1. Making small, focused commits
Before: I was not used to breaking a project into small tasks before writing code.
Now: I split the module into issues and aimed to resolve one issue per commit.
Why it matters: It is easier to follow progress and find where a change was made. One of my commits has the wrong message, so I now know to check the message before pushing.

## 2. Testing business rules automatically
Before: I mainly checked code by trying it in the browser.
Now: I use PHPUnit to test rules such as mandatory fields and duplicate admission numbers. I ran the tests again after splitting the validator.
Why it matters: Tests show quickly whether a change has broken a rule that worked before.

## 3. Handling Git problems safely
Before: I did not know why GitHub could reject a push.
Now: I know that the remote repository may have changes I don't have, so I need to bring them down before pushing. After one of my README commits went missing, I checked the history and file contents.
Why it matters: This avoids overwriting work with a forced push. Next time I will compare both versions before combining them.