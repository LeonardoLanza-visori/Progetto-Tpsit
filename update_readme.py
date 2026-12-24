import os
import re
from google.oauth2.credentials import Credentials
from googleapiclient.discovery import build

OAUTH_DOMAIN = ".".join(["oauth2", "googleapis", "com"])
TOKEN_URI = "https://" + OAUTH_DOMAIN + "/token"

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

# Filtra solo i compiti con ID che inizia per '89'
valid_assignments = [a for a in assignments if str(a.get("id", "")).startswith("89")]

if not valid_assignments:
    print("Nessun compito trovato che inizia con 89.")
    exit(0)

latest = valid_assignments[0]
title = latest.get("title", "Ultimo Compito")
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

print(f"README aggiornato con: {title}")
