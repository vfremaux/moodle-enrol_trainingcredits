This plugin allows users to be "loaded" with training credits. 

All courses using this enrollment method will be available for self
enrolmenet to students still having credits within their account.

Enrolling in course will count down credits from the account.
All credit burning are logged into an additional table.

The plugin provides a cross-module API to load account with credits
from an external module, say, f.e. Moodle courseshop.

##########

Quantified credits. 

Courses that are using this enrollment method can tell the plugin
how many credits can be burn using the standard "course amount" 
information.

Thus some courses might be "cheaper" than other courses.

=============== 2025011400 (X.X.0001) :

Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.
Coding style: MOODLE_INTERNAL checks are added or moved before the first instruction of the included PHP files.
