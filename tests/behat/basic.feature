@availability @availability_completionother
Feature: Basic tests for Activity completion in other course

  @javascript
  Scenario: Plugin availability_completionother appears in the list of installed additional plugins
    Given I log in as "admin"
    When I navigate to "Plugins > Plugins overview" in site administration
    And I follow "Additional plugins"
    Then I should see "Activity completion in other course"
    And I should see "availability_completionother"
