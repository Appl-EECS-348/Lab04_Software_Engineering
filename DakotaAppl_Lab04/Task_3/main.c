#include <stdio.h>
#include "isOdd.h"

int main() {
    int num;
    printf("Enter a number: ");
    scanf("%d", &num);

    if (isOdd(num)) {
        printf("%d is odd.\n", num);
    }
    return 0;
}
