/*describe("Myfirsttest", function() {
    it("Does not do mush!", function() {
        expect(true).to.equal(true)
    })
})*/

describe("Myfirsttest", function() {
    it('Verify title-Positive Test', function() {
        cy.visit("https://opensource-demo.orangehrmlive.com/")
        cy.title().should("eq", "OrangeHRM")
    })
    
    it('Verify title-Negative Test', function() {
        cy.visit("https://opensource-demo.orangehrmlive.com/")
        cy.title().should("eq", "OrangeHRM123")
    })
})