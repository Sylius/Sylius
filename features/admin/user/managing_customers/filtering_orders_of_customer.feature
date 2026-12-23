@managing_customers
Feature: Filtering orders of a customer
    In order to quickly find orders of a specific customer containing specific products
    As an Administrator
    I want to be able to filter orders of a customer

    Background:
        Given the store operates on a single channel in "United States"
        And the store has a product "PHP T-Shirt"
        And the store has a product "Symfony Mug"
        And the store ships everywhere for Free
        And the store allows paying with "Cash on Delivery"
        And a customer "logan@wolverine.com" placed an order "#00000007"
        And the customer bought a single "PHP T-Shirt"
        And the customer chose "Free" shipping method to "United States" with "Cash on Delivery" payment
        And a customer "logan@wolverine.com" placed an order "#00000008"
        And the customer bought a single "Symfony Mug"
        And the customer chose "Free" shipping method to "United States" with "Cash on Delivery" payment
        And a customer "eric@magneto.com" placed an order "#00000009"
        And the customer bought a single "PHP T-Shirt"
        And the customer chose "Free" shipping method to "United States" with "Cash on Delivery" payment
        And I am logged in as an administrator

    @no-api @ui @mink:chromedriver
    Scenario: Filtering orders of a customer by product
        When I browse orders of a customer "logan@wolverine.com"
        And I filter the orders by product "PHP T-Shirt"
        Then I should see a single order in the list
        And I should see the order with number "#00000007" in the list

    @no-api @ui @mink:chromedriver
    Scenario: Filtering orders of a customer by variant
        When I browse orders of a customer "logan@wolverine.com"
        And I filter the orders by variant "PHP T-Shirt"
        Then I should see a single order in the list
        And I should see the order with number "#00000007" in the list
