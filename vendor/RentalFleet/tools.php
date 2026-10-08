<?php

function createHeaderEntry(string $headerName, array $values): string {
  
    return $headerName . ': ' . implode(', ', $values);
}