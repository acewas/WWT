#!/usr/bin/env python3
"""HTTP smoke tests for the PHP/MySQL site using only the Python standard library."""

import http.cookiejar
import re
import urllib.error
import urllib.parse
import urllib.request
import xml.etree.ElementTree as ET


BASE_URL = "http://127.0.0.1:8080"
cookies = http.cookiejar.CookieJar()
client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cookies))


def get(path):
    with client.open(BASE_URL + path, timeout=10) as response:
        return response.status, response.headers, response.read()


def post(path, values):
    data = urllib.parse.urlencode(values).encode("utf-8")
    request = urllib.request.Request(BASE_URL + path, data=data, method="POST")
    with client.open(request, timeout=10) as response:
        return response.status, response.read()


for path in (
    "/",
    "/about",
    "/services",
    "/products",
    "/projects",
    "/careers",
    "/outreach",
    "/mentorship",
    "/faqs",
    "/contact",
    "/blog",
    "/admin/setup",
    "/health",
):
    status, _, body = get(path)
    assert status == 200, f"{path} returned {status}"
    if path == "/":
        assert b"Pandora Deployed Inc" in body
        assert b"Sustainable &amp; renewable energy" in body

try:
    get("/not-a-real-page")
    raise AssertionError("Unknown routes should return 404.")
except urllib.error.HTTPError as error:
    assert error.code == 404

status, headers, sitemap = get("/sitemap.xml")
assert status == 200
ET.fromstring(sitemap)
assert "xml" in headers.get("Content-Type", "")

status, _, robots = get("/robots.txt")
assert status == 200
assert b"Sitemap: http://127.0.0.1:8080/sitemap.xml" in robots

_, _, contact_form = get("/contact")
csrf = re.search(rb'name="csrf_token" value="([^"]+)"', contact_form)
assert csrf is not None, "Contact form should contain a CSRF token."
status, response = post(
    "/contact",
    {
        "csrf_token": csrf.group(1).decode(),
        "next": "/contact",
        "name": "Workflow Test",
        "email": "workflow-test@example.invalid",
        "subject": "Deployment smoke test",
        "message": "Test message; not a real customer inquiry.",
    },
)
assert status == 200
assert b"Your message has been received" in response

status, response = post(
    "/newsletter/subscribe",
    {
        "csrf_token": csrf.group(1).decode(),
        "next": "/",
        "email": "workflow-subscriber@example.invalid",
    },
)
assert status == 200
assert b"You are subscribed" in response
