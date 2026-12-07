# GitHub Team Workflow

```mermaid
flowchart TD
    A["Clone Repository"] --> B["Create Feature Branch"]
    B --> C["Write / Update Code"]
    C --> D["Test Locally"]
    D --> E["Commit Changes"]
    E --> F["Push to GitHub"]
    F --> G["Create Pull Request"]
    G --> H["Team Lead Reviews"]
    H --> I{"Approved?"}
    I -->|Yes| J["Squash and Merge"]
    I -->|No| K["Request Changes"]
    K --> C
    J --> L["Update Local Main"]
```
