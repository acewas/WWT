#!/usr/bin/env python3
"""Export public Django content for the PHP/MySQL site; omit all submissions and accounts."""

import json
import os
import sys
from datetime import date, datetime, timezone as datetime_timezone
from decimal import Decimal

os.environ.setdefault("DJANGO_SETTINGS_MODULE", "website.settings")

import django

django.setup()

from django.core.serializers.json import DjangoJSONEncoder
from django.utils import timezone

from blog.models import Category, Post, Tag
from commerce.models import (
    JobOpening,
    MentorshipCohort,
    OutreachEvent,
    Partner,
    PricingPlan,
    Product,
    Project,
    Service,
    TeamMember,
    Testimonial,
)


def mysql_value(value):
    if isinstance(value, datetime):
        if value.tzinfo is not None:
            value = value.astimezone(datetime_timezone.utc).replace(tzinfo=None)
        return value.strftime("%Y-%m-%d %H:%M:%S")
    if isinstance(value, date):
        return value.isoformat()
    if isinstance(value, Decimal):
        return str(value)
    return value


def export(queryset, fields, aliases=None):
    aliases = aliases or {}
    return [
        {aliases.get(field, field): mysql_value(value) for field, value in item.items()}
        for item in queryset.values(*fields)
    ]


def main():
    published_posts = list(
        Post.objects.filter(published=True, published_at__lte=timezone.now())
        .select_related("category", "author")
        .order_by("id")
    )
    post_ids = [post.id for post in published_posts]
    category_ids = sorted({post.category_id for post in published_posts if post.category_id})
    tags_by_post = {}
    all_tag_ids = set()
    for post in published_posts:
        ids = list(post.tags.values_list("id", flat=True))
        tags_by_post[post.id] = ids
        all_tag_ids.update(ids)

    tables = {
        "services": export(
            Service.objects.filter(is_active=True, slug__isnull=False).order_by("id"),
            ["id", "title", "slug", "area", "summary", "description", "technologies", "industries", "benefits", "icon", "order", "is_active"],
            {"order": "display_order"},
        ),
        "products": export(
            Product.objects.filter(is_active=True).order_by("id"),
            ["id", "name", "slug", "description", "price", "image", "is_featured", "is_active"],
            {"image": "image_path"},
        ),
        "team_members": export(
            TeamMember.objects.filter(is_active=True).order_by("id"),
            ["id", "name", "role", "bio", "photo", "linkedin", "order", "is_active"],
            {"photo": "photo_path", "order": "display_order"},
        ),
        "partners": export(
            Partner.objects.filter(is_active=True).order_by("id"),
            ["id", "name", "description", "logo", "website", "is_active"],
            {"logo": "logo_path"},
        ),
        "projects": export(
            Project.objects.filter(is_published=True).order_by("id"),
            ["id", "title", "slug", "project_type", "summary", "description", "image", "client", "location", "year", "technologies", "outcome", "is_featured", "is_published", "created_at"],
            {"image": "image_path", "year": "project_year"},
        ),
        "job_openings": export(
            JobOpening.objects.filter(is_active=True).order_by("id"),
            ["id", "title", "slug", "location", "employment_type", "summary", "responsibilities", "requirements", "closing_date", "is_active", "created_at"],
        ),
        "outreach_events": export(
            OutreachEvent.objects.filter(is_published=True).order_by("id"),
            ["id", "title", "slug", "summary", "description", "program_type", "location", "event_date", "image", "is_published", "created_at"],
            {"image": "image_path"},
        ),
        "mentorship_cohorts": export(
            MentorshipCohort.objects.filter(is_open=True).order_by("id"),
            ["id", "title", "slug", "track", "summary", "description", "start_date", "application_deadline", "is_open", "created_at"],
        ),
        "testimonials": export(
            Testimonial.objects.filter(is_active=True).order_by("id"),
            ["id", "name", "role", "quote", "is_active"],
        ),
        "pricing_plans": export(
            PricingPlan.objects.all().order_by("id"),
            ["id", "name", "price", "description", "features", "is_featured", "order"],
            {"order": "display_order"},
        ),
        "blog_categories": export(
            Category.objects.filter(id__in=category_ids).order_by("id"),
            ["id", "name", "slug", "description"],
        ),
        "blog_tags": export(
            Tag.objects.filter(id__in=sorted(all_tag_ids)).order_by("id"),
            ["id", "name", "slug"],
        ),
        "blog_posts": [
            {
                "id": post.id,
                "category_id": post.category_id,
                "title": post.title,
                "slug": post.slug,
                "author_name": post.author.get_username(),
                "summary": post.summary,
                "content": post.content,
                "featured_image_path": post.featured_image.name or None,
                "is_published": post.published,
                "published_at": mysql_value(post.published_at),
                "created_at": mysql_value(post.created_at),
                "updated_at": mysql_value(post.updated_at),
            }
            for post in published_posts
        ],
        "blog_post_tags": [
            {"post_id": post_id, "tag_id": tag_id}
            for post_id, tag_ids in tags_by_post.items()
            for tag_id in tag_ids
        ],
    }

    json.dump(
        {"schema_version": 1, "tables": tables},
        sys.stdout,
        cls=DjangoJSONEncoder,
        ensure_ascii=False,
        indent=2,
    )
    sys.stdout.write("\n")


if __name__ == "__main__":
    main()
