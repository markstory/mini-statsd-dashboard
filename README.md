# Mini StatsD Dashboard

A rudimentary metrics dashboard compatible with the SQLite backend of [markstory/rust-statsd-server](https://github.com/markstory/rust-statsd-server).

I wanted a light-weight metrics viewer that is easy to run locally.

## Installation

1. Clone the repository.
2. Install dependencies with `composer install`.
3. Use `rust-statsd-server` to record metrics into a SQLite database.

## Configuration

1. Configure `Datasources.metrics` to point to the SQLite database.

## Running

Run `bin/cake server` and go to `localhost:8765/metrics/` to view the auto-generated dashboard based on the metrics found in Sqlite.
