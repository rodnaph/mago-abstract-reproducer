# Abstract __invoke Reproducer

Reproduces a possible issue with classes in implementations of abstract classes.

## Reproduce

```
$> composer install
$> vendor/bin/mago analyze
error[non-existent-function]: Method `Rod\AbstractClassReproducer\App\Implementation::__invoke` could not be found.
   ┌─ src/App/File.php:10:9
   │
10 │         $class();
   │         ^^^^^^ Undefined method `Rod\AbstractClassReproducer\App\Implementation::__invoke` called here
   │
   = This often means the function/method is misspelled, not imported correctly (e.g., missing `use` statement for namespaced functions), or not defined/autoloaded.
   = Help: Check for typos in `Rod\AbstractClassReproducer\App\Implementation::__invoke`. Verify namespace imports if applicable, and ensure the method is defined and accessible.

error: found 1 issues: 1 error(s)
```
