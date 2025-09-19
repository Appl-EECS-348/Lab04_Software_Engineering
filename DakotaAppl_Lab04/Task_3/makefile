# Compiler and flags
CC = gcc
CFLAGS = -Wall -g

# Files
OBJS = main.o isOdd.o
DEPS = isOdd.h
TARGET = isOddTest

# Default target
all: $(TARGET)

# Rule to build the target
$(TARGET): $(OBJS)
	$(CC) $(CFLAGS) -o $(TARGET) $(OBJS)

# Compile object files
main.o: main.c $(DEPS)
	$(CC) $(CFLAGS) -c main.c

isOdd.o: isOdd.c $(DEPS)
	$(CC) $(CFLAGS) -c isOdd.c

# Clean rule
clean:
	rm -f $(OBJS) $(TARGET)
