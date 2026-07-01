//https://github.com/hardik05/Damn_Vulnerable_C_Program/blob/master/imgRead.c

#include<stdio.h>
#include<stdlib.h>
#include<string.h>

struct Image
{
	char header[4];
	int width;
	int height;
	char data[10];
};

int ProcessImage(char* filename){

	FILE *fp;
	char ch;
	struct Image img;

	fp = fopen(filename,"r"); 

	if(fp == NULL)
	{
		printf("\nCan't open file or file doesn't exist.");
		exit(0);
	}

	printf("\n\tHeader\twidth\theight\tdata\t\r\n");

	/* Sane upper bound for attacker-controlled dimensions. */
	#define MAX_DIM 65535

	while(fread(&img,sizeof(img),1,fp)>0){
		/* Ensure header/data print as bounded strings even if not NUL-terminated. */
		char hdr[sizeof(img.header)+1];
		char dat[sizeof(img.data)+1];
		memcpy(hdr, img.header, sizeof(img.header));
		hdr[sizeof(img.header)] = '\0';
		memcpy(dat, img.data, sizeof(img.data));
		dat[sizeof(img.data)] = '\0';
		printf("\n\t%s\t%d\t%d\t%s\r\n",hdr,img.width,img.height,dat);

		/* Validate sizes to avoid zero/overflow-driven bad paths. */
		if (img.width <= 0 || img.height <= 0 ||
		    img.width > MAX_DIM || img.height > MAX_DIM) {
			printf("Invalid image dimensions.\n");
			continue;
		}

		size_t size1 = (size_t)img.width + (size_t)img.height;
		if (size1 < sizeof(img.data))
			size1 = sizeof(img.data);
		char* buff1=(char*)malloc(size1);
		if (buff1 == NULL) {
			printf("Allocation failure.\n");
			continue;
		}

		memcpy(buff1,img.data,sizeof(img.data));

		/* buff1 still valid here: safe in-bounds write, no UAF. */
		if(size1 == 123456){
			buff1[0]='a';
		}

		size_t size2 = (size_t)img.width - (size_t)img.height + 100;
		if (size2 < sizeof(img.data))
			size2 = sizeof(img.data);
		char* buff2=(char*)malloc(size2);
		if (buff2 == NULL) {
			printf("Allocation failure.\n");
			free(buff1);
			buff1 = NULL;
			continue;
		}

		memcpy(buff2,img.data,sizeof(img.data));

		int size3= img.width/img.height; /* height != 0 (validated). */

		char buff3[10];
		size_t alloc3 = (size_t)size3;
		if (alloc3 < sizeof(img.data))
			alloc3 = sizeof(img.data);
		char* buff4 =(char*)malloc(alloc3);
		if (buff4 == NULL) {
			printf("Allocation failure.\n");
			free(buff1);
			buff1 = NULL;
			free(buff2);
			buff2 = NULL;
			continue;
		}
		memcpy(buff4,img.data,sizeof(img.data));

		/* Bound all indices to the actual buffer sizes. */
		size_t idx3 = (size_t)size3 < sizeof(buff3) ? (size_t)size3 : sizeof(buff3)-1;
		size_t idx4 = alloc3 > 0 ? (alloc3 - 1) : 0;

		char OOBR_stack = buff3[idx3];
		char OOBR_heap = buff4[idx4];
		(void)OOBR_stack;
		(void)OOBR_heap;

		buff3[idx3]='c';
		buff4[idx4]='c';

		/* Each allocation freed exactly once, with NULL-after-free discipline. */
		free(buff1);
		buff1 = NULL;
		free(buff2);
		buff2 = NULL;
		free(buff4);
		buff4 = NULL;
	}
	fclose(fp);
}

int main(int argc,char **argv)
{
	ProcessImage(argv[1]);
}
