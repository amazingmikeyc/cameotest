Mike's Cameo Test
=================

I've gone about trying to create a simple but clean Laravel test. It's not perfect and given more time I would improve a few things but it seems to work! I've avoided using LLMs to do my thinking for me. 

I made an assumption that the field in Calls "stage" is what is meant by "status" referred to later on.

Key things I was going for
1. **Trying to keep the Controller very simple** - I've opted for using a custom Request object to keep that validation out of the controller. I've also put the actual query into the model.
2. **Getting Laravel to format for me** - To avoid reinventing the wheel I've tried to use things like Resources and Collections to help me format the outputs.
3. **Generalised testing** - The tests I've written are front-end tests that are meant to be as generic as possible, testing mostly the validation, so they won't break if data changes


Things I'd improve
1. My tests are repetitive and not that comprehensive; I would be much smarter re: dataProviders etc to get all the combinations of inputs/outputs
2. The tests aren't checking that the data is actually correct. This is mainly because my seeders randomised data. What I probably should have done initially is been more deliberate about the data I seeded so I had some numbers to compare for the testing.
3. The route is just defined as a whole URL in web.php, rather than one in api.php or a place that reflects it's hierarchy with the right middleware etc.

