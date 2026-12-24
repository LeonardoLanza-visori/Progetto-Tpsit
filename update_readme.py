import os
import re
from google.oauth2.credentials import Credentials
from googleapiclient.discovery import build

S = chr(47)
TOKEN_URI = f"https:{S}{S}https://googleapis.com{S}token"

creds = Credentials(
    None,
    refresh_token=os.environ["GOOGLE_REFRESH_TOKEN"],
    token_uri=TOKEN_URI,
    client_id=os.environ["GOOGLE_CLIENT_ID"],
    client_secret=os.environ["GOOGLE_CLIENT_SECRET"],
)

service = build("classroom", "v1", credentials=creds)
course_id = os.environ["CLASSROOM_COURSE_ID"]

results = service.courses().courseWork().list(courseId=course_id).execute()
assignments = results.get("courseWork", [])

# Filter strictly for items whose ID starts with '89'
valid_assignments = [a for a in assignments if str(a.get("id", "")).startswith("89")]

if not valid_assignments:
    print("No assignments found starting with 89.")
    exit(0)

latest = valid_assignments[0]
title = latest.get("title", "Latest Assignment")
link = latest.get("alternateLink")

with open("README.md", "r", encoding="utf-8") as f:
    readme = f.read()

new_section = (
    f"<!-- LATEST_ASSIGNMENT_START -->\n"
    f"👉 **[{title}]({link})**\n"
    f"<!-- LATEST_ASSIGNMENT_END -->"
)

updated_readme = re.sub(
    r"<!-- LATEST_ASSIGNMENT_START -->.*?<!-- LATEST_ASSIGNMENT_END -->",
    new_section,
    readme,
    flags=re.DOTALL,
)

with open("README.md", "w", encoding="utf-8") as f:
    f.write(updated_readme)

print(f"Updated README with: {title}")
