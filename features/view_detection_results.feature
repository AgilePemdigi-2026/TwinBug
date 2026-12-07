Feature: View Detection Results
  As a developer, I want to view the detection results
  so that I can see the historical bug reports that are similar to my report.

  Background:
    Given I am logged in as a developer

  Scenario: View Detection Results Success
    Given a bug report "Tombol checkout tidak berfungsi" with completed detection and similar reports
    When I open the detection results of that bug report
    Then I should see "Top similar historical reports"
    And each result should display "Tombol checkout tidak merespon", "Text", and "Final"

  Scenario: View Detection Results (no similar reports found)
    Given a bug report "Laporan pembayaran gagal" with completed detection and no similar reports
    When I open the detection results of that bug report
    Then I should see the message "No similar historical reports found."

  Scenario: View Detailed Comparison of Similar Report
    Given a bug report "Tombol checkout tidak berfungsi" with completed detection and similar reports
    When I open the detection results of that bug report
    And I click on a similar report "Tombol checkout tidak merespon"
    Then I should see the text similarity score and image similarity score of the comparison
    And I should see the screenshots of both reports side by side

  Scenario: Detection Results Still Processing
    Given a bug report "Laporan sedang dianalisis" with detection status "processing"
    When I open the detection results of that bug report
    Then I should see the message "Analisis kemiripan sedang diproses. Silakan cek kembali beberapa saat lagi."
