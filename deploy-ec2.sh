#!/usr/bin/env bash
# Old name, kept so "bash deploy-ec2.sh" still works. Use deploy.sh instead.
# The site runs on the Oracle Cloud server; the AWS EC2 server is retired.
echo "ℹ️  deploy-ec2.sh is now deploy.sh; running that." >&2
exec bash "$(dirname "$0")/deploy.sh" "$@"
